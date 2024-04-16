<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="2.0"
                xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
                xmlns:outline="http://wkhtmltopdf.org/outline"
                xmlns="http://www.w3.org/1999/xhtml">
<xsl:output doctype-public="-//W3C//DTD XHTML 1.0 Strict//EN"
            doctype-system="http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"
        	indent="yes" />
	<xsl:template match="outline:outline">
		<html>
			<head>
				<title>Table of Contents</title>
				<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
			
				<style>
					html, body {
						font-family: "Inter", sans-serif;
					}
					* { box-sizing: border-box; }
					.section-header {
						margin-bottom: 24px;
						page-break-before: always;
					}
					.section-header p {
						font-size: 10px;
						font-weight: 500;
						color: #767676;
						margin: 0;
					}
					.section-header h1 {
						font-size: 18px;
						font-weight: 700;
						line-height: 1.25;
						margin: 0;
					}
					ul.toc {
						list-style: none;
						margin: 0;
						padding: 0;
					}
					ul.toc li div {
						margin: 0;
						padding: 0;
						overflow: hidden;
						clear: both;
					}
					ul.toc li div a {
						display: block;
						float: right;
						width: 90%;
						font-size: 10px;
						line-height: 22px;
						font-weight: 700;
						padding-left: 16px;
					}

					.page {
						display: block;
						float: left;
						text-align: right;
						font-size: 10px;
						line-height: 22px;
						width: 10%;
						padding-right: 10px;
					}
					
					// Second level ul
					ul.toc li ul {
						list-style: none;
						margin: 0;
						padding: 0;
					}
					ul.toc li ul li {
						list-style: none;
						padding: 0;
						margin: 0;
					}
					ul.toc li ul li div {
						margin: 0;
						padding: 0;
						overflow: hidden;
						clear: both;
					}
					ul.toc li ul li div a {
						margin: 0;
						padding: 0;
						padding-left: 32px;
						font-weight: 400;
					}

					// Third level ul
					ul.toc li ul li ul {
						list-style: none;
						margin: 0;
						padding: 0;
					}
					ul.toc li ul li ul li {
						list-style: none;
						padding: 0;
						margin: 0;
					}
					ul.toc li ul li ul li div {
						margin: 0;
						padding: 0;
						overflow: hidden;
						clear: both;
					}
					ul.toc li ul li ul li div a {
						margin: 0;
						padding: 0;
						padding-left: 40px;
						font-weight: 400;
					}
				</style>
			</head>
			<body>
				<div class="section-header">
					<p>Document</p>
					<h1>Contents</h1>
				</div>
				<ul class="toc">
					<xsl:apply-templates select="outline:item/outline:item"/>
				</ul>
			</body>
		</html>
	</xsl:template>
	<xsl:template match="outline:item">
		<li>
			<xsl:if test="@title!=''">
				<div>
					<span class="page">
						<xsl:value-of select="@page" />
					</span>
					<a>
						<xsl:if test="@link">
						<xsl:attribute name="href"><xsl:value-of select="@link"/></xsl:attribute>
						</xsl:if>
						<xsl:if test="@backLink">
						<xsl:attribute name="name"><xsl:value-of select="@backLink"/></xsl:attribute>
						</xsl:if>
						<xsl:value-of select="@title" /> 
					</a>
				</div>
			</xsl:if>
			<ul style="margin: 0; padding: 0;">
				<xsl:comment>added to prevent self-closing tags in QtXmlPatterns</xsl:comment>
				<xsl:apply-templates select="outline:item"/>
			</ul>
		</li>
	</xsl:template>
</xsl:stylesheet>
