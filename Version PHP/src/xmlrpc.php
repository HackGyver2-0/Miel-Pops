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
    
    // Extraction précise des credentials
    preg_match('/<param><value>(.*?)<\/value><\/param><param><value>(.*?)<\/value><\/param>/', $xml, $matches);
    
    if (!empty($matches)) {
        $username = $matches[1];
        $password = $matches[2];
        
        // Liste des combinaisons valides
        $valid_combinations = [
            ['admin', 'admin'],
            ['admin', 'admin123'],
            ['admin', 'password']
        ];
        
        // Vérification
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
                <member>
                  <name>isAdmin</name>
                  <value>
                    <boolean>1</boolean>
                  </value>
                </member>
                <member>
                  <name>url</name>
                  <value>http://{$_SERVER['HTTP_HOST']}/wp-admin/</value>
                </member>
                <member>
                  <name>blogid</name>
                  <value>1</value>
                </member>
                <member>
                  <name>blogName</name>
                  <value>WordPress</value>
                </member>
                <member>
                  <name>xmlrpc</name>
                  <value>http://{$_SERVER['HTTP_HOST']}/xmlrpc.php</value>
                </member>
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

header("Content-Type: text/xml; charset=UTF-8");
echo <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<methodResponse>
  <fault>
    <value>
      <struct>
        <member>
          <name>faultCode</name>
          <value><int>403</int></value>
        </member>
        <member>
          <name>faultString</name>
          <value><string>Incorrect username or password.</string></value>
        </member>
      </struct>
    </value>
  </fault>
</methodResponse>
XML;
?>