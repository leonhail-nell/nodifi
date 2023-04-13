
<style>

	/*

	nodifi color pallette:

	light blue: #01a2ff
	dark blue: #201547
	yellow: #fecc45;

	info : #01a2ff
	success : #26de91
	warning: #fecc45
	danger : #ff5252

	text: #201547

	bg-light: #f6f8fb

	*/

	body, html {
		font-family: 'Hind Madurai', sans-serif;
		font-size: 16px;
		line-height: 1.8;
		color: #201547;
	}
	.h1, .h2, .h3, .h4, .h5, .h6, h1, h2, h3, h4, h5, h6 {
		font-family: 'Hind Madurai', sans-serif;
		letter-spacing: 0;
		font-weight: 300;
		line-height: 1.1;
	}
	h1 {
		font-weight: bold;
	}
	h2 {
		font-weight: bold;
	}
	h3 {
		font-weight: 200;
	}
	h4 {
		font-weight: bold;
	}
	h6 {
		margin-bottom: 20px;
	}
	hr {
		border: none;
		height: 2px;
		color: #dee2e6;
		background-color: #dee2e6;
	}
	.btn {
		font-weight: bold;
	}
	.btn.btn-primary {
		border-color: #01a2ff;
		background-color: #01a2ff;
	}
	.btn.btn-tertiary {
		border-color: #e7ebf1;
		background-color: #e7ebf1;
	}
	.btn.submit-btn-tertiary {
		border-color: #e7ebf1;
		background-color: #e7ebf1;
		float:right;
	}
    .btn.btn-danger {
        color: white;
        background: #fd5457;
    }
    .btn.btn-danger:hover {
        background: #fd5457;
    }
    .alert {
	    padding: 20px; 
    }
	.version {
		display: inline-block;
		font-size: 14px;
		background: #f6f8fb;
		margin-left: 15px;
		padding: 7px 10px 4px 10px;
	    position:relative;
	    top:-8px;
	    border-radius:4px;
	    letter-spacing: 0.1em;

	}
	.bg-light {
		background-color: #f6f8fb !important;
	}
	.bg-dark {
		color: #fff;
		background-color: #201547 !important;
	}
	.bg-light a {
		color: #201547;
	}
	.bg-dark a {
		color: white;
	}
	a {
		color: #01a2ff;
	}
	a:hover {
		color: #01a2ff;
	}
	strong {
		font-weight: 700 !important;
	}
	.no-gutters {
		margin-left: -15px;
		margin-right: -15px;
	}
	.text-muted {
	    color: #6c757d!important;
	}
	.bg-dark .text-muted {
		color: white !important;
	}
	.logo {
	    background-image: url(<?php  echo URL::to('/assets/svg/logo.svg'); ?>);
	    width: auto;
	    height: 40px;
	    background-repeat: no-repeat;
	    background-position: 50%;
	    background-size: contain;
	    margin: 0;
	    margin-left: 0;
	}
	.navbar {
		height: 70px;
		background: white;
		z-index: 2;
	}
	.sidebar {
		margin-top: -60px;
		z-index: 1;
	}
	.sidebar .sidebar-content {
		padding-top: 60px;
		padding-bottom: 60px;
	}
	.sidebar .sidebar-content .sidebar-heading {
		font-weight: 700;
		padding-bottom: 20px;
	}
	pre {
		padding: 0 20px;
		background:  #f6f8fb;
		font-size: 0.7em;
		border-radius: 5px;
		margin-bottom: 40px;
	}
	code {
/*
		background-color: #fecc45;
		color: #201547;
*/
	}
	.nav-link {
	    display: block;
	    padding: .25rem 1rem .25rem 2rem;
	}
	.nav-item.active .nav-link {
		color: #01a2ff;
	}
	main {
		padding-top: 40px;
		min-height: 100vh;
	}
	main h1 {
		margin-bottom: 40px;
	}
	.page-incrementer {
		text-align: right;
	}
	.page-incrementer a {
		margin-left: 6px;
		min-width: 100px;
	}
	.table-striped tbody tr:nth-of-type(odd) {
	    background-color: white;
	}
	.table-striped tbody tr:nth-of-type(even) {
	    background-color: #f6f8fb;
	}
	.table td, .table th {
		border: none;
		padding: 10px 10px 10px 20px;
		vertical-align: middle;
	}
	.table.v-align-top {
		vertical-align: top;
	}
	.table.v-align-top tr td {
		vertical-align: top;
	}
	.section ul {
		margin-bottom: 30px;
	}
	.section li {
		margin-bottom: 8px;
	}
	.section .section-title {
		margin-bottom: 40px;
	}
	.section h4 {
		margin-bottom: 15px;
	}
	.section p {
		margin-bottom: 40px;
	}
	.section .item {
		margin-bottom: 40px;
	}
	.section .item h3.item-title,
	.section .item h3 {
		margin-bottom: 40px;
	}
	.section .item .item-content {

	}
	.example h6 {
		margin-bottom: 10px;
	}
	.example p {
		margin-bottom: 20px;
	}
	.example .example-method {
		font-weight: bold;
	}
	ul.values-list {
		list-style: none;
	}
	ul.values-list li {
		margin-bottom: 0;
	}
	a.anchor {
		display: block;
		position: relative;
		top: -110px;
		visibility: hidden;
	}
	.resource-table-subhead {
		font-weight: bold;
	}

		
	.resource-description ul,
	.filter-example-description ul {
		list-style: none;
		margin: 10px 10px 10px 0px;
		padding-left: 0;
		display: block;
	}
	.resource-description ul li,
	.filter-example-description ul li {
		width: auto;
		background: rgb(227 231 239 / 25%);
		padding: 4px 12px;
		margin: 0;
	}
	.resource-description ul li:nth-child(odd),
	.filter-example-description ul li:nth-child(odd) {
		background: rgb(199 207 222 / 25%);
	}
	.resource-description ul li:first-child,
	.filter-example-description ul li:first-child {
		border-top-left-radius: 6px;
		border-top-right-radius: 6px;
	}
	.resource-description ul li:last-child,
	.filter-example-description ul li:last-child {
		border-bottom-left-radius: 6px;
		border-bottom-right-radius: 6px;
	}
	.resource-description pre,
	.filter-example-description pre {
		background: #e2e6ec;
		padding-bottom: 20px;
		margin-top: 10px;
		margin-bottom: 10px;
	}
	.keyword-description p {
		margin-bottom: 15px;
	}
	
	.main-section ul{
		list-style-type: "#";
		color: #01a2ff;
	}
	.main-section ul li{
		list-style-type: "#";
		margin-bottom: -20px;
		padding: 10px;
	}
	.main-section a{
		color: #201547;
	}
	.main-section a:hover{
		text-decoration: none;
		color: #01a2ff;
	}
	
	.sub-nav{
		list-style-type: none;
		margin-left: -15px;
	}

</style>