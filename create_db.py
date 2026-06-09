import mysql.connector

try:
    connection = mysql.connector.connect(
        host="127.0.0.1",
        user="root",
        password=""
    )
    cursor = connection.cursor()
    cursor.execute("CREATE DATABASE IF NOT EXISTS workia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")
    print("Database created successfully")
    cursor.close()
    connection.close()
except Exception as e:
    print(f"Error: {e}")
