<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
    <xsl:template match="/">
        <html>
            <head>
                <title>MielPops - Flux RSS</title>
                <meta charset="UTF-8"/>
                <style>
                    body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
                    h2 { color: #4285F4; }
                    .item { margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #ccc; }
                    .title { font-weight: bold; font-size: 14px; }
                    .date { color: gray; font-size: 12px; }
                </style>
            </head>
            <body>
                <h2>MielPops - Derniers Logs</h2>
                <xsl:apply-templates select="rss/channel/item"/>
            </body>
        </html>
    </xsl:template>

    <xsl:template match="item">
        <div class="item">
            <span class="title"><xsl:value-of select="title"/></span><br/>
            <span class="date"><xsl:value-of select="pubDate"/></span><br/>
            <p><xsl:value-of select="description"/></p>
        </div>
    </xsl:template>
</xsl:stylesheet>