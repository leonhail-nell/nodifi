<?php

namespace App\Http\Helpers\Boxapi;

trait BoxContent
{
    /*
    |
    | ================================= Folder API Methods ==================================
    | Check documentation here https://box-content.readme.io/reference#folder-object
    |
    */

    /* Get the details of the mentioned folder */
    public function getFolderInfo($folder_id)
    {
        $url = $this->api_url."/folders/$folder_id";

        return $this->get($url);
    }

    /* Get the list of items in the mentioned folder */
    public function getFolderItems($folder_id)
    {
        $url = $this->api_url."/folders/$folder_id/items?limit=".config('boxapi.folder_limit');

        return $this->get($url);
    }

    /* Create folder */
    public function createFolder($name, $parent_id)
    {
        $url = $this->api_url.'/folders';
        //$data = "-d '{\"name\":\"$name\", \"parent\": {\"id\": \"$parent_id\"}}'";

        if (config('app.env') === 'local') {
            $data = [
                'name' => $name,
                'parent' => [
                    'id' => $parent_id,
                ],
            ];
        } else {
            //JOY: Adding forward slash to run in both windows and linux
            $string = "{\"name\":\"$name\", \"parent\": {\"id\": \"$parent_id\"}}";
            $param = addslashes($string);
            $data = '-d '.'"'.$param.'"';
        }

        return $this->post($url, $data);
    }

    /* Update folder */
    public function updateFolder($folder_id, $folder_name)
    {
        $url = $this->api_url."/folders/$folder_id";
        $data = "-d '{\"name\":\"$folder_name\"}'";

        return $this->put($url, $data);
    }

    /* Delete folder */
    public function deleteFolder($folder_id)
    {
        $url = $this->api_url."/folders/$folder_id";

        return $this->delete($url);
    }

    /* Copy folder */
    public function copyFolder($folder_id, $folder_dest_id)
    {
        $url = $this->api_url."/folders/$folder_id/copy";
        $data = "-d '{\"parent\": {\"id\": \"$folder_dest_id\"}}'";

        return $this->post($url, $data);
    }

    /* Create shared link folder */
    public function createSharedLinkFolder($folder_id)
    {
        $url = $this->api_url."/folders/$folder_id";
        $data = "-d '{\"shared_link\": {\"access\": \"open\"}}'";

        return $this->put($url, $data);
    }

    /* Get folder collaborations */
    public function getFolderCollaborations($folder_id)
    {
        $url = $this->api_url."/folders/$folder_id/collaborations";

        return $this->get($url);
    }

    /* Get trashed items */
    public function getTrashedItems($limit = 10, $offset = 0)
    {
        $url = $this->api_url."/folders/trash/items?limit=$limit&offset=$offset";

        return $this->get($url);
    }

    /* Get trashed folder */
    public function getTrashedFolder($folder_id)
    {
        $url = $this->api_url."/folders/$folder_id/trash";

        return $this->get($url);
    }

    /* Delete folder permanently */
    public function deleteFolderPermanent($folder_id)
    {
        $url = $this->api_url."/folders/$folder_id/trash";

        return $this->delete($url);
    }

    /* Restore a folder */
    public function restoreFolder($folder_id, $newname = '')
    {
        $url = $this->api_url."/folders/$folder_id";
        if (empty($newname)) {
            $data = "-d '{\"name\": \"$newname\"}'";
        }

        return $this->post($url, $data);
    }

    /*
    |
    | ================================= File API Methods ==================================
    | Check Box documentation here https://box-content.readme.io/reference#files
    |
    */

    /* Get the details of the mentioned file */
    public function getFileInfo($file_id)
    {
        $url = $this->api_url."/files/$file_id";

        return $this->get($url);
    }

    /* Update file */
    public function updateFileInfo($file_id, $file_name)
    {
        $url = $this->api_url."/files/$file_id";
        $data = "-d '{\"name\":\"$file_name\"}'";

        return $this->put($url, $data);
    }

    /* Toggle lock or unlock a file */
    public function toggleLock($file_id, $lockType = null, $expire = null, $canDownload = false)
    {
        $url = $this->api_url."/files/$file_id";
        $data = "-d '{\"lock\":{\"type\": \"$lockType\", \"expires_at\": \"$expire\", \"is_download_prevented\": $canDownload}'";

        return $this->put($url, $data);
    }

    /* Download file */
    public function downloadFile($file_id)
    {

        //set the headers
        $headers = $this->auth_header_php;

        $curl = curl_init();

        //set the options
        curl_setopt($curl, CURLOPT_URL, $this->api_url."/files/$file_id/content");
        curl_setopt($curl, CURLOPT_HTTPHEADER, [$headers]);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true); //returns to a variable instead of straight to page
        curl_setopt($curl, CURLOPT_HEADER, true); //returns headers as part of output
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false); //I needed this for it to work
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2); //I needed this for it to work

        $headers = curl_exec($curl); //because the returned page is blank, this will include headers only

        return curl_getinfo($curl, CURLINFO_REDIRECT_URL);
    }

    /* Upload a file */
    public function uploadFile($filename, $parent_id, $name = null)
    {
        $url = $this->upload_url.'/files/content';

        if (! isset($name)) {
            $name = basename($filename);
        }

        $attributes = "-F attributes='{\"name\":\"$name\", \"parent\":{\"id\":\"$parent_id\"}}'";
        $attributes = $attributes." -F file=@$filename";

        // $json = json_encode(array(
        // 	'name' => $name,
        // 	'parent' => array('id' => $parent_id)
        // 	));

        // $params = array(
        // 		'attributes' => $json,
        // 		'file'=>curl_file_create($filename)
        // 		);

        // return $this->post($url, $params);
        return $this->post($url, $attributes);
    }

    /* Upload Multiple File */
    public function uploadMultipleFile($files, $parent_id)
    {
        $url = $this->upload_url.'/files/content';
        $count = count($files);

        $curl_arr = [];
        $master = curl_multi_init();
        $ctr = 0;

        for ($i = 0; $i < $count; $i++) {
            $json = json_encode([
                    'name' => basename($files[$i]),
                    'parent' => ['id' => $parent_id],
                    ]);

            $params = [
                    'attributes' => $json,
                    'file' => curl_file_create($files[$i]),
                    ];

            $curl_arr[$i] = curl_init($url);
            curl_setopt($curl_arr[$i], CURLOPT_HTTPHEADER, [$this->auth_header_php]);
            curl_setopt($curl_arr[$i], CURLOPT_HEADER, true); //returns headers as part of output
            curl_setopt($curl_arr[$i], CURLOPT_POST, 1);
            curl_setopt($curl_arr[$i], CURLOPT_POSTFIELDS, $params);
            curl_setopt($curl_arr[$i], CURLOPT_RETURNTRANSFER, true);
            curl_multi_add_handle($master, $curl_arr[$i]);
        }

        do {
            curl_multi_exec($master, $running);
        } while ($running > 0);

        return true;
    }

    /* Delete a file */
    public function deleteFile($file_id)
    {
        $url = $this->api_url."/files/$file_id";

        return $this->delete($url);
    }

    /* Update a file - new upload to update content of file */
    public function updateFile($filename, $file_id)
    {
        $url = $this->upload_url.'/files/$file_id/content';
        $attributes = $attributes." -F file=@$filename";

        return $this->post($url, $attributes);
    }

    /* Copy a file */
    public function copyFile($file_id, $folder_dest_id)
    {
        $url = $this->api_url."/files/$file_id/copy";
        $data = "-d '{\"parent\": {\"id\": \"$folder_dest_id\"}}'";

        return $this->post($url, $data);
    }

    /* Get thumbnail of a file */
    public function getThumbnail($file_id, $min_height = '256', $min_width = '256', $max_height = '256', $max_width = '256')
    {
        $url = $this->api_url."/files/$file_id/thumbnail.png?min_height=$min_height&min_width=$min_width&max_height=$min_width&max_width=$min_width";

        //set the headers
        $headers = $this->auth_header_php;

        $curl = curl_init();

        //set the options
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, [$headers]);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true); //returns to a variable instead of straight to page
        curl_setopt($curl, CURLOPT_HEADER, true); //returns headers as part of output
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false); //I needed this for it to work
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2); //I needed this for it to work

        $response = curl_exec($curl); //because the returned page is blank, this will include headers only

        // Then, after your curl_exec call:
        $header_size = curl_getinfo($curl, CURLINFO_HEADER_SIZE);
        $header = substr($response, 0, $header_size);
        $body = substr($response, $header_size);

        return $body;
    }

    /* Get embed link of a file */
    public function getEmbedLink($file_id)
    {
        $url = $this->api_url."/files/$file_id?fields=expiring_embed_link";

        return $this->get($url);
    }

    /* Share a file */
    public function createShareLink($file_id, $access)
    {
        $url = $this->api_url."/files/$file_id";
        $data = "-d '{\"shared_link\": {\"access\": \"$access\"}}'";

        return $this->put($url, $data);
    }

    /* Get trashed file */
    public function getTrashedFile($file_id)
    {
        $url = $this->api_url."/files/$file_id/trash";

        return $this->get($url);
    }

    /* Delete file permanently */
    public function deleteFilePermanent($file_id)
    {
        $url = $this->api_url."/files/$file_id/trash";

        return $this->delete($url);
    }

    /* Restore a file */
    public function restoreItem($file_id, $newname = '')
    {
        $url = $this->api_url."/files/$file_id";
        if (empty($newname)) {
            $data = "-d '{\"name\": \"$newname\"}'";
        }

        return $this->post($url, $data);
    }

    /* View comments */
    public function viewComments($file_id)
    {
        $url = $this->api_url."/files/$file_id/comments";

        return $this->get($url);
    }

    /* Get file tasks */
    public function getFileTasks($file_id)
    {
        $url = $this->api_url."/files/$file_id/tasks";

        return $this->get($url);
    }

    /* Search for files/folders */
    public function search($query, $type = '', $scope = 'user_content', $limit = 100)
    {
        $url = $this->api_url."/search?query=$query&type=$type&scope=$scope&limit=$limit";

        return $this->get($url);
    }

    // ================================= Helper Methods ==================================

    protected function get($url)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [$this->auth_header_php]);
        curl_setopt($ch, CURLOPT_HEADER, true); //returns headers as part of output
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);

        $data = substr($response, $header_size);

        return json_decode($data, true);
    }

    protected function post($url, $data = '')
    {
        if (is_array($data)) {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [$this->auth_header_php]);
            curl_setopt($ch, CURLOPT_HEADER, true); //returns headers as part of output
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
            curl_close($ch);

            $data = substr($response, $header_size);
        } else {
            $data = shell_exec("curl $url $this->auth_header $data -X POST");
        }

        return $data;
    }

    protected function put($url, $data = '')
    {
        //$data = shell_exec("curl $url $this->auth_header $data -X PUT");
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [$this->auth_header_php]);
        curl_setopt($ch, CURLOPT_HEADER, true); //returns headers as part of output
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        $response = curl_exec($ch);
        $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);

        $data = substr($response, $header_size);

        return $data;
    }

    protected function delete($url)
    {
        //$data = shell_exec("curl $url $this->auth_header -X DELETE");

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [$this->auth_header_php]);
        curl_setopt($ch, CURLOPT_HEADER, true); //returns headers as part of output
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        $response = curl_exec($ch);
        $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);

        $data = substr($response, $header_size);

        return $data;
    }
}
