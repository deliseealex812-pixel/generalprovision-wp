# General Provision website

Livesite at: [https://www.generalprovision.com](https://www.generalprovision.com)

# Setup

1. Clone the repo [git@github.com:TrimAgency/generalprovision.git](git@github.com:TrimAgency/generalprovision.git)

2. Configure the development URL by adding the following code in `wp-config.php` under `WP_DEBUG_DISPLAY`:

```php
define('WP_HOME','http://localhost:8000');
define('WP_SITEURL','http://localhost:8000');
```

3. Build the Docker container
   `$ docker-compose up`

4 Export content from the live site

- Login to `https://www.generalprovision.com/wp-admin` and navigate to `https://www.generalprovision.com/wp-admin/admin.php?page=ai1wm_export`
- Export the site to 'file' and download to your local directory

5. Allow large file uploads. In `.htaccess` add:

```bash
php_value upload_max_filesize 12800M
php_value post_max_size 12800M
php_value memory_limit 25600M
php_value max_execution_time 3000
php_value max_input_time 3000
```

6.  Install the importer plugin locally

- Login to `http://localhost:8000/wp-admin` and navigate to `http://localhost:8000/wp-admin/plugin-install.php`
- Install and activate the plugin [All-in-One WP Migration](https://wordpress.org/plugins/all-in-one-wp-migration/)
- After the plugin is installed navigate to `http://localhost:8000/wp-admin/admin.php?page=ai1wm_import#` and import the downloaded file
- Wait....... and follow the prompts

7. After your database, updates, login with your username and password (the same one as the live site).
