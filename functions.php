<?php

// Compute the absolute base URL of this app (with trailing slash)
function base_url(): string {
	$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
	$scheme = $https ? 'https' : 'http';
	$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
	// Directory of the current script (project root when serving from root)
	$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
	if ($scriptDir === '' || $scriptDir === '.') { $scriptDir = '/'; }
	// Ensure single trailing slash
	$base = rtrim("$scheme://$host" . ($scriptDir === '/' ? '' : $scriptDir), '/') . '/';
	return $base;
}

// Helper to build absolute URLs for internal links/assets
function url(string $path): string {
	return base_url() . ltrim($path, '/');
}

// Helper to build asset URLs (alias of url)
function asset(string $path): string { return url($path); }

function check_login($con)
{
	if(isset($_SESSION['user_id']))
	{
		$id=$_SESSION['user_id'];
		$query="select * from users where user_id = '$id' limit 1";
		
		$result = mysqli_query($con,$query);
		if($result&&mysqli_num_rows($result)>0)
		{
			$user_data=mysqli_fetch_assoc($result);
			return $user_data;
		}
	}
	//redirect to login
	header("Location: " . url('login.php'));
	die;
}
function random_num($length)
{
	$text="";
	if($length<5)
	{
		$length=5;
	}
	$len=rand(4,$length);
	for($i=0;$i<$len;$i++)
	{
		$text .=rand(0,9);
	}
	return $text;
}
	