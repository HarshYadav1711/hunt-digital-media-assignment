from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.chrome.service import Service
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
import time

service = Service("C:/Users/harsh/Downloads/chromedriver-win64/chromedriver-win64/chromedriver.exe")
driver = webdriver.Chrome(service=service)

try:
    driver.get("http://da.adlynk.in:8000/login")

    wait = WebDriverWait(driver, 10)

    email_input = wait.until(
        EC.presence_of_element_located((By.ID, "email"))
    )
    password_input = wait.until(
        EC.presence_of_element_located((By.ID, "password"))
    )

    email_input.send_keys("testuser@example.com")
    password_input.send_keys("randompassword123")

    time.sleep(3)

finally:
    driver.quit()
