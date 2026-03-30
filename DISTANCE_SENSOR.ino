#include <ESP8266WiFi.h>
#include <ESP8266HTTPClient.h>
#include <WiFiClient.h>

// 1. WiFi Settings
const char* ssid = "STUDENT 4675";
const char* password = "12341234";

// 2. Server Path (Koresha IP ya Laptop yawe aho koresha localhost)
const char* serverName = "http://192.168.137.243/iot_project/Insert.php";

// 3. Pins kuri Lolin (D4 na D5)
const int trigPin = 2;  // GPIO 2 (D4)
const int echoPin = 14; // GPIO 14 (D5)

void setup() {
  Serial.begin(115200);
  pinMode(trigPin, OUTPUT);
  pinMode(echoPin, INPUT);

  WiFi.begin(ssid, password);
  Serial.print("Connecting to WiFi");
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }
  Serial.println("\n✅ WiFi Connected!");
}

void loop() {
  if (WiFi.status() == WL_CONNECTED) {
    // A. Gupima Intera (Distance)
    digitalWrite(trigPin, LOW);
    delayMicroseconds(2);
    digitalWrite(trigPin, HIGH);
    delayMicroseconds(10);
    digitalWrite(trigPin, LOW);

    long duration = pulseIn(echoPin, HIGH);
    float distanceCm = duration * 0.034 / 2;

    if (distanceCm > 0 && distanceCm < 400) {
      Serial.print("Distance: ");
      Serial.print(distanceCm);
      Serial.println(" cm");

      // B. Kohereza kuri PHP (JSON)
      WiFiClient client;
      HTTPClient http;
      http.begin(client, serverName);
      http.addHeader("Content-Type", "application/json");

      String jsonData = "{\"distance\":" + String(distanceCm) + "}";
      int httpResponseCode = http.POST(jsonData);

      if (httpResponseCode > 0) {
        Serial.printf("HTTP Response: %d\n", httpResponseCode);
      } else {
        Serial.printf("Error: %s\n", http.errorToString(httpResponseCode).c_str());
      }
      http.end();
    }
  }
  delay(1000); // Yoherereze buri masegonda 3
}