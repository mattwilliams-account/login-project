Matthew Williams
903027716

# Install
After XAMPP is set up the only steps needed to be taken to run this login page is:
1.  Git clone the repo somewhere
```
git clone https://github.com/mattwilliams-account/login-project.git
```
2.  Move the "login-project" folder to the location where htdocs is stored for XAMPP (/opt/lampp/htdocs for linux & C:\xampp\htdocs for windows) 
> on linux the permissions for "login-project" folder need to be changed to root:root due to being placed in /opt 
3. (Optional) replace the index.php file in htdocs with "index.php" in the "login-project" folder and navigate to:
```
http://localhost/
```
2. (If not replacing index) navigate to:
```
http://localhost/login-project/dashboard.php
```
# Test Credentials
username:
`student`
password:
`123`
# Reflection
This project was my first experience with front-end development. This was my first time using anything to do with XAMPP and the interactions with databases and php logic code. With that said, this project was a great foundation to start with. I not only picked up on php coding and how server-side logic is handled but also how to debug and handle multiple systems interacting with each other. One of the most challenging parts for me was the database connection code in login.php. The reason this was challenging was my unfamiliarity with coding in php and the mysql php extension. Ultimately, I relied heavily on php's documentation of prepared sql statements (https://www.php.net/manual/en/mysqli.quickstart.prepared-statements.php). Additionally, I found it confusing at first to pull the information from users using the $POST method. To conclude, This project was a great foundation and helped me familiarized or refresh myself with what front-end development actually consist of, SQL, php, and XAMPP. 
# Video
[https://github.com/mattwilliams-account/login-project/blob/main/login-showcase.mp4]
