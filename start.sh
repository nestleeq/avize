#!/data/data/com.termux/files/usr/bin/bash
cd ~/vize
echo "Site:  http://127.0.0.1:8080"
echo "Panel: http://127.0.0.1:8080/vz-7k2mq9"
php -S 0.0.0.0:8080 api/index.php
