<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Scanner Upload to MySQL</title>

<script src="https://cdn.asprise.com/scannerjs/scanner.js"></script>

<style>
body{
    font-family:Arial;
    margin:20px;
}
button{
    padding:10px 20px;
}
#preview{
    margin-top:20px;
    max-width:500px;
    border:1px solid #ccc;
}
</style>

</head>
<body>

<h2>Scan Document</h2>

<button onclick="scanDocument()">Scan & Save</button>

<p id="status">Ready</p>

<img id="preview" style="display:none;">

<script>

function scanDocument()
{
    document.getElementById("status").innerHTML = "Scanning...";

    scanner.scan(displayPreview,{
        output_settings:[
            {
                type:"return-base64",
                format:"jpg",
                resolution:200
            }
        ]
    });
}

function displayPreview(successful, mesg, response)
{
    if(!successful)
    {
        document.getElementById("status").innerHTML =
            "Scan Failed : " + mesg;
        return;
    }

    let scannedImages =
        scanner.getScannedImages(response,true,false);

    if(scannedImages.length === 0)
    {
        document.getElementById("status").innerHTML =
            "No image scanned";
        return;
    }

    let scannedImage = scannedImages[0];

    document.getElementById("preview").src =
        scannedImage.src;

    document.getElementById("preview").style.display =
        "block";

    document.getElementById("status").innerHTML =
        "Uploading to server...";

    fetch("../php/save_scan_document.php",{
        method:"POST",
        headers:{
            "Content-Type":"application/json"
        },
        body:JSON.stringify({
            image: scannedImage.src,
            document_name: "Citizenship"
        })
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById("status").innerHTML = data;
    })
    .catch(error => {
        document.getElementById("status").innerHTML =
            error;
    });
}

</script>

</body>
</html>
