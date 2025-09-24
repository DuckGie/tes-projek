function enableInputs() {
    var inputNames = ['nama', 'no_hp', 'tanggal_lahir', 'jenkel', 'alamat', 'email', 'password'];

    inputNames.forEach(function (inputName) {
        var inputElement = document.getElementsByName(inputName)[0];

        if (inputElement) {
            inputElement.disabled = false;
            inputElement.setAttribute('name', 'enable_' + inputName);
        }
    });
}


function validateForm1() {
  var inputNama = document.getElementById("inputNama").value;
  var jenkel = document.getElementsByName("jenkel")[0].value;
  var tanggalLahir = document.getElementsByName("tanggal_lahir")[0].value;
  var namaJurusan = document.getElementsByName("nama_jurusan")[0].value;

  if (inputNama === "" || jenkel === "" || tanggalLahir === "" || namaJurusan === "") {
    alert("Harap isi semua kolom!");
    return false;
  }

  document.getElementById("registrationForm").submit();
}

function validateForm2() {
  var deskripsi = document.getElementsByName("deskripsi")[0].value;
  var fileToUpload = document.getElementById("fileToUpload").value;

  if (!deskripsi || !fileToUpload) {
    alert("Harap isi semua kolom!");
    return false;
  }

  document.getElementById("registrationForm").submit();
}

function validateForm3() {
  var alamat = document.getElementsByName("alamat")[0].value;
  var no_hp = document.getElementById("inputNoHp").value;


  if (!alamat || !no_hp) {
    alert("Harap isi semua kolom!");
    return false;
  }

  document.getElementById("registrationForm").submit();
}

function validateForm4() {
  var email = document.getElementsByName("email")[0].value;
  var password = document.getElementById("password").value;


  if (!alamat || !no_hp) {
    alert("Harap isi semua kolom!");
    return false;
  }

  document.getElementById("registrationForm").submit();
}

document.getElementById('inputNoHp').addEventListener('input', function(event) {
    let inputValue = event.target.value;
    let sanitizedValue = inputValue.replace(/\D/g, '');

    if (inputValue !== sanitizedValue) {
      event.target.value = sanitizedValue;
    }

    if (sanitizedValue.length > 13) {
      event.target.value = sanitizedValue.slice(0, 13);
    }
});

function cleanInput(input) {
  var cleanedValue = input.value.replace(/[^A-Za-z\s]/g, '');
  input.value = cleanedValue;
}

function cleanAlamatInput(input) {
  var cleanedValue = input.value.replace(/[^A-Za-z0-9\s.,]/g, '');
  input.value = cleanedValue;
}