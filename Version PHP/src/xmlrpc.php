<?php
require_once('MielPops_inc/config.php');
require_once('MielPops_inc/functions.php');
insert_log();

// Vérifie si l'URL contient "xmlrpc.php?rsd"
if (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], 'xmlrpc.php?rsd') !== false) {
    header("Content-Type: text/xml; charset=UTF-8");
    $siteUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'];

    echo <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<rsd version="1.0">
  <service>
    <engineName>WordPress</engineName>
    <engineLink>https://wordpress.org/</engineLink>
    <homePageLink>{$siteUrl}</homePageLink>
    <apis>
      <api name="WordPress" blogID="1" preferred="true" apiLink="{$siteUrl}/xmlrpc.php"/>
      <api name="Movable Type" blogID="1" preferred="true" apiLink="{$siteUrl}/xmlrpc.php"/>
      <api name="MetaWeblog" blogID="1" preferred="true" apiLink="{$siteUrl}/xmlrpc.php"/>
      <api name="Blogger" blogID="1" preferred="true" apiLink="{$siteUrl}/xmlrpc.php"/>
      <api name="WP-API" blogID="1" preferred="true" apiLink="{$siteUrl}/index.php/wp-json/"/>
    </apis>
  </service>
</rsd>
XML;
    exit;
}

// Si c'est une requête POST XML-RPC
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $xml = file_get_contents('php://input');

    // les combinaisons gagnantes
    $valid_combinations = [
        ['admin', 'admin'],
        ['admin', 'admin123'],
        ['admin', 'password']
    ];

    // Check si c'est system.multicall
    if (strpos($xml, 'system.multicall') !== false) {
        $responses = [];
        $has_valid = false;
        $valid_response = null;
        
        preg_match_all('/<struct>.*?<member><name>methodName<\/name><value><string>wp\.getUsersBlogs<\/string><\/value><\/member>.*?<member><name>params<\/name><value><array><data><value><array><data><value><string>([^<]+)<\/string><\/value><value><string>([^<]+)<\/string><\/value><\/data><\/array><\/value><\/data><\/array><\/value><\/member>.*?<\/struct>/s', $xml, $matches, PREG_SET_ORDER);
        
        foreach ($matches as $match) {
            $username = trim($match[1]);
            $password = trim($match[2]);
            
            $is_valid = false;
            foreach ($valid_combinations as $combo) {
                if ($username === $combo[0] && $password === $combo[1]) {
                    $is_valid = true;
                    $has_valid = true;
                    // la premiere rep valide
                    if ($valid_response === null) {
                        $valid_response = <<<XML
<value>
  <array>
    <data>
      <value>
        <struct>
          <member><name>isAdmin</name><value><boolean>1</boolean></value></member>
          <member><name>url</name><value><string>http://{$_SERVER['HTTP_HOST']}/wp-admin/</string></value></member>
          <member><name>blogid</name><value><string>1</string></value></member>
          <member><name>blogName</name><value><string>WordPress</string></value></member>
          <member><name>xmlrpc</name><value><string>http://{$_SERVER['HTTP_HOST']}/xmlrpc.php</string></value></member>
        </struct>
      </value>
    </data>
  </array>
</value>
XML;
                    }
                    break;
                }
            }
            
            if (!$is_valid) {
                $responses[] = <<<XML
<value>
  <array>
    <data>
      <value>
        <struct>
          <member><name>faultCode</name><value><int>403</int></value></member>
          <member><name>faultString</name><value><string>Incorrect username or password.</string></value></member>
        </struct>
      </value>
    </data>
  </array>
</value>
XML;
            }
        }
        
        header("Content-Type: text/xml; charset=UTF-8");
        if ($has_valid) {
            // l'array de reponse pour le multicalll
            echo <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<methodResponse>
  <params>
    <param>
      <value>
        <array>
          <data>
            $valid_response
          </data>
        </array>
      </value>
    </param>
  </params>
</methodResponse>
XML;
        } else {
            // pas de combinaisons valide
            $response_data = implode("\n", $responses);
            echo <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<methodResponse>
  <params>
    <param>
      <value>
        <array>
          <data>
            $response_data
          </data>
        </array>
      </value>
    </param>
  </params>
</methodResponse>
XML;
        }
        exit;
    }
    
    // single req wp.getUsersBlogs
    if (strpos($xml, 'wp.getUsersBlogs') !== false && strpos($xml, 'system.multicall') === false) {
        $username = $password = '';
        if (preg_match('/<param><value><string>([^<]+)<\/string><\/value><\/param>\s*<param><value><string>([^<]+)<\/string><\/value><\/param>/', $xml, $matches)) {
            $username = trim($matches[1]);
            $password = trim($matches[2]);
            
            $is_valid = false;
            foreach ($valid_combinations as $combo) {
                if ($username === $combo[0] && $password === $combo[1]) {
                    $is_valid = true;
                    break;
                }
            }

            if ($is_valid) {
                header("Content-Type: text/xml; charset=UTF-8");
                echo <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<methodResponse>
  <params>
    <param>
      <value>
        <array>
          <data>
            <value>
              <struct>
                <member><name>isAdmin</name><value><boolean>1</boolean></value></member>
                <member><name>url</name><value><string>http://{$_SERVER['HTTP_HOST']}/wp-admin/</string></value></member>
                <member><name>blogid</name><value><string>1</string></value></member>
                <member><name>blogName</name><value><string>WordPress</string></value></member>
                <member><name>xmlrpc</name><value><string>http://{$_SERVER['HTTP_HOST']}/xmlrpc.php</string></value></member>
              </struct>
            </value>
          </data>
        </array>
      </value>
    </param>
  </params>
</methodResponse>
XML;
                exit;
            }
        }
    }

    // réponse par défault
    header("Content-Type: text/xml; charset=UTF-8");
    echo <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<methodResponse>
  <fault>
    <value>
      <struct>
        <member><name>faultCode</name><value><int>403</int></value></member>
        <member><name>faultString</name><value><string>Incorrect username or password.</string></value></member>
      </struct>
    </value>
  </fault>
</methodResponse>
XML;
    exit;
}

// rep par default pour le get
header("Content-Type: text/xml; charset=UTF-8");
echo <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<methodResponse>
  <fault>
    <value>
      <struct>
        <member><name>faultCode</name><value><int>403</int></value></member>
        <member><name>faultString</name><value><string>XML-RPC server accepts POST requests only.</string></value></member>
      </struct>
    </value>
  </fault>
</methodResponse>
XML;
?>