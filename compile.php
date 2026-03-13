<?php
$code = $_POST['code'] ?? '';
$lang_id = intval($_POST['language_id'] ?? 54);
$user_id = $_SESSION['user_id'];
$prob_id = intval($_POST['problem_id']);
$contest_id = $_POST['contest_id'];

$data=["source_code"=>$code,"language_id"=>$lang_id];
$ch=curl_init("https://judge0-ce.p.rapidapi.com/submissions?base64_encoded=false&wait=true");
curl_setopt_array($ch,[
  CURLOPT_RETURNTRANSFER=>true,
  CURLOPT_POSTFIELDS=>json_encode($data),
  CURLOPT_HTTPHEADER=>[
    "Content-Type: application/json",
    "X-RapidAPI-Key: YOUR_API_KEY",
    "X-RapidAPI-Host: judge0-ce.p.rapidapi.com"
  ]
]);
$response=json_decode(curl_exec($ch),true);

// Save submission
$stmt=$conn->prepare("INSERT INTO submissions (user_id,problem_id,contest_id,code,verdict) VALUES (?,?,?,?,?)");
$stmt->bind_param("iisss",$user_id,$prob_id,$contest_id,$code,$response['status']['description']);
$stmt->execute();

echo "<h3>Result: {$response['status']['description']}</h3>";
echo "<pre>Output:\n{$response['stdout']}</pre>";
?>