<?php
use PHPUnit\Framework\TestCase;

class IntegrationTest extends TestCase
{
    public function testDatabaseConnectionAndRegister()
    {
        $conn = new mysqli("localhost", "root", "", "db_savings_test");
        $this->assertTrue($conn instanceof mysqli, "DB connection failed");

        $username = "testuser_" . rand(100, 999);
        $pass = password_hash("123", PASSWORD_DEFAULT);
        $conn->query("INSERT INTO users (username, password_hash) VALUES ('$username', '$pass')");
        
        $result = $conn->query("SELECT * FROM users WHERE username = '$username'");
        $this->assertEquals(1, $result->num_rows, "User not registered");
        $conn->close();
    }
}