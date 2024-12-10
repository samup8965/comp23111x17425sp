<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve month and day from POST request
    $month = $_POST['month'];
    $day = $_POST['day'];

    // Validate the input
    if ($month >= 1 && $month <= 12 && $day >= 1 && $day <= 31) {
        // Construct the API URL
        $url = "http://numbersapi.com/{$month}/{$day}/date?json";
        
        // Use cURL to fetch the data from the API
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);

        // Decode the JSON response
        $data = json_decode($response, true);

        // Check if the data contains a fact
        if (isset($data['text'])) {
            echo "<h2>Facts for {$month}/{$day}:</h2>";
            for ($i = 0; $i < 5; $i++) {
                echo "<p>Fact " . ($i + 1) . ": {$data['text']}</p>";
            }
        } else {
            echo "<p>No facts found. Try a different date.</p>";
        }
    } else {
        echo "<p>Please enter a valid month (1-12) and day (1-31).</p>";
    }
}
?>


<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $year = $_POST['year'];

    if ($year >= 0) {
        $url = "http://numbersapi.com/{$year}/year?json";
        
        // Fetch and decode the response
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        
        $data = json_decode($response, true);
        echo "<h2>Fact about year {$year}:</h2>";
        echo "<p>{$data['text']}</p>";
    } else {
        echo "<p>Please enter a valid year.</p>";
    }
}
?>
