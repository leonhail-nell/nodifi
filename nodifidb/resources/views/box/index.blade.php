<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="utf-8" />
    <!-- polyfill.io only loads the polyfills your browser needs -->
    <script src="https://cdn.polyfill.io/v2/polyfill.min.js?features=es6,Intl"></script>
    <!-- Alternatively, use polyfill hosted on the Box CDN
    <script src="https://cdn01.boxcdn.net/polyfills/core-js/2.5.3/core.min.js"></script> 
    -->

    <!-- Latest version of the explorer css for your locale -->
    <link rel="stylesheet" href="https://cdn01.boxcdn.net/platform/elements/4.4.0/en-US/explorer.css" />
</head>
<style>
	.be-logo{
		display: none !important;
	}
</style>
<body>
    <div class="box-container" id="box-container" style="height:500px"></div>
    <input type="hidden" id="box_token" value="{{ $token }}">
    <input type="hidden" id="folder_id" value="{{ $folder }}">
    {{-- {!! csrf_field() !!} --}}
    <!-- Latest version of the explorer js for your locale -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn01.boxcdn.net/platform/elements/4.4.0/en-US/explorer.js"></script>
    <script>
        var folderId = $('#folder_id').val();
        var accessToken = $('#box_token').val();
        var contentExplorer = new Box.ContentExplorer();
        contentExplorer.show(folderId, accessToken, {
            container: '.box-container',
            canDownload: true,
            canDelete: false,
            canRename: false,
            canUpload: true,
            canShare: false,
            canCreateNewFolder: false
        });
    </script>
</body>
</html>
