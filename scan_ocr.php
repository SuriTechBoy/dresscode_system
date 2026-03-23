<?php 
session_start();
?>

<!DOCTYPE html>
<html>
<head>

<title>Scan Student ID</title>

<script src="https://cdn.jsdelivr.net/npm/tesseract.js@4/dist/tesseract.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/face-api.js"></script>

<style>

body{
background:#f2f2f2;
font-family:Arial;
}

.container{
width:800px;
margin:auto;
margin-top:40px;
}

.card{
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 15px rgba(0,0,0,0.2);
text-align:center;
}

.video-wrapper{
position:relative;
display:inline-block;
}

video{
border-radius:10px;
width:640px;
height:auto;
}

#faceCanvas{
position:absolute;
top:0;
left:0;
}

/* scanner frame */

.scan-box{
position:absolute;
top:15%;
left:10%;
width:80%;
height:70%;
border:3px solid #00ff00;
border-radius:8px;
box-shadow:0 0 15px #00ff00;
}

#status{
margin-top:15px;
font-weight:bold;
color:#333;
}

</style>
<meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body>

<div class="container">

<div class="card">

<h3>📷 AI Student ID Scanner</h3>

<div class="video-wrapper">

<video id="video" autoplay playsinline></video>
<canvas id="faceCanvas"></canvas>

<div class="scan-box"></div>

</div>

<p id="status">🔍 Scanning... Please hold ID steady</p>
<canvas id="canvas" style="display:none;"></canvas>

<audio id="beep" preload="auto">
<source src="sounds/beep_short.ogg" type="audio/ogg">
</audio>

<form id="scanForm" action="index.php" method="POST">

<input type="hidden" name="roll" id="roll">
<input type="hidden" name="name" id="name">
<input type="hidden" name="branch" id="branch">
<input type="hidden" name="image" id="image">

</form>

</div>
<button onclick="history.back()" class="btn btn-secondary">
⬅ Back
</button>
</div>

<script>

let video=document.getElementById("video");
let canvas=document.getElementById("canvas");
let context=canvas.getContext("2d");
let faceCanvas=document.getElementById("faceCanvas");
let faceCtx=faceCanvas.getContext("2d");

let scanning=true;

navigator.mediaDevices.getUserMedia({
video:{width:1280,height:720}
})
.then(stream=>{
video.srcObject=stream;
})
.catch(err=>{
document.getElementById("status").innerHTML="Camera error";
});

/* LOAD FACE MODEL */

async function loadFaceModel(){

await faceapi.nets.tinyFaceDetector.loadFromUri('models/tiny_face_detector');
}

loadFaceModel();

/* FACE DETECTION */

async function detectFace(){

faceCanvas.width=video.videoWidth;
faceCanvas.height=video.videoHeight;

const detections=await faceapi.detectAllFaces(
video,
new faceapi.TinyFaceDetectorOptions()
);

const resized=faceapi.resizeResults(detections,{
width:video.videoWidth,
height:video.videoHeight
});

faceCtx.clearRect(0,0,faceCanvas.width,faceCanvas.height);

faceapi.draw.drawDetections(faceCanvas,resized);

}
document.getElementById("status").innerHTML="🔍 Detecting ID...";
/* OCR SCANNING */

function scanFrame(){

if(!scanning) return;

canvas.width=video.videoWidth;
canvas.height=video.videoHeight;

context.drawImage(video,0,0);

let imageData=canvas.toDataURL("image/png");

Tesseract.recognize(canvas,'eng')

.then(result=>{

let rawText=result.data.text;

let cleanText=rawText.replace(/\s/g,'').toUpperCase();

/* roll detection */

let rollMatch=
cleanText.match(/[0-9]{2}BFA[0-9]{2}L[0-9]{2}/) ||
cleanText.match(/[0-9]{2}BFA[0-9]{5}/);

/* branch detection */

let branchMatch=cleanText.match(/CSE|ECE|EEE|MECH|CIVIL/);

/* name detection */

let lines=rawText.split("\n");

let name="";

for(let i=0;i<lines.length;i++){

let line=lines[i].toUpperCase().trim();

if(line.match(/[0-9]{2}BFA/)){

for(let j=i-1;j>=0 && j>=i-3;j--){

let candidate=lines[j].trim();

let clean=candidate.replace(/[^A-Za-z ]/g,"").trim();

if(clean.length>5 &&
!clean.toUpperCase().includes("COLLEGE") &&
!clean.toUpperCase().includes("ENGINEERING") &&
!clean.toUpperCase().includes("PRINCIPAL")){

name=clean;
break;

}

}

break;

}

}

name=name.replace(/[^A-Za-z ]/g,"").trim();
name=name.replace(/\s{2,}/g," ");
name=name.toLowerCase().replace(/\b\w/g,l=>l.toUpperCase());

if(rollMatch){

let beep=document.getElementById("beep");

beep.currentTime=0;
beep.play();

scanning=false;

document.getElementById("status").innerHTML="✅ ID Detected : "+rollMatch[0];

document.getElementById("roll").value=rollMatch[0];
document.getElementById("name").value=name;
document.getElementById("branch").value=branchMatch?branchMatch[0]:"CSE";
document.getElementById("image").value=imageData;

setTimeout(function(){
document.getElementById("scanForm").submit();
},800);

}

});

}

/* AUTO SCAN */

setInterval(scanFrame,1500);

/* FACE DETECT EVERY 500ms */

setInterval(detectFace,500);

</script>

</body>
</html>