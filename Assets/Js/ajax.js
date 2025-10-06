let keyword = document.querySelector("#search");
let container = document.querySelector("#main");

keyword.addEventListener("keyup", () => {
  //ajax
  var xhr = new XMLHttpRequest();

  xhr.onreadystatechange = function () {
    if (xhr.readyState == 4 && xhr.status == 200) {
      container.innerHTML = xhr.responseText;
    }
  };

  xhr.open("GET", "./apps/ajax.php?search=" + keyword.value, true);
  xhr.send();
});