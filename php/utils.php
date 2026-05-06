<?php
    // UTILS.PHP

    // Database connection and errors handling.
    function set_sql_config($_hostname, $_username, $_password, $_dbname)
    {
        $_conn = mysqli_connect($_hostname, $_username, $_password, $_dbname);

        if (!$_conn)
        {
            echo "Database connection error".mysqli_connect_error();
            exit;
        }

        return $_conn;
    }

    // Footer link setup
    function set_footer_link($_source_url)
    {
        if (!empty($_source_url))
        {
            $link = $_source_url;
            return $link;
        }

        $link = "https://github.com/zqfdrshj/blocus-chatroom";
        return $link;
    }

    // Generates random 256bit key
    function generate_sha256_key($_file)
    {
        $k = random_bytes(32);
        file_put_contents($_file, $k);
        chmod($_file, 0600);
        define("KEY", $k);
    }

    // Creates master key for database encryption
    function set_encryption_master_key()
    {
        define("ENCRYPTION_METHOD", "AES-256-CTR");
        $key_file = __DIR__ . '/.key.secret';

        if (!file_exists($key_file))
        {
            generate_sha256_key($key_file);
        }

        else
        {
            define("KEY", file_get_contents($key_file));
        }

        return;
    }

    // Special chars escaping (with backward compatibility lol).
    function sec($data)
    {
        $data = trim($data);
        $data = stripslashes($data);
        $data = strip_tags($data);

        return $data;
    }

    // Checks if user is admin
    function is_admin($_token)
    {
        if (!isset($_SESSION['unique_id']))
        {
            return false;
        }

        if ($_SESSION['unique_id'] !== $_token)
        {
            return false;
        }

        return true;
    }
?>

