function validateForm() {
    let name = document.getElementById("name").value;
    let companyName = document.getElementById("companyName").value;
    let email = document.getElementById("email").value;
    let age = document.getElementById("age").value;
    let message = document.getElementById("message").value;
    let errorElement = document.getElementById("error");

  if (
    name.trim() === "" ||
    companyName.trim() === "" ||
    email.trim() === "" ||
    age.trim() === "" ||
    message.trim() === ""
  ) {

    let ids = ["name","companyName","email","age","message"];
    let firstEmpty = ids.find(id => document.getElementById(id).value.trim() === "");
    if (firstEmpty) document.getElementById(firstEmpty).focus();

    alert("必須項目が未入力です。入力内容をご確認ください。");
    return false;
  }

  let summary =
  "下記の内容を本当に送信しますか？\n\n" +
  "お名前⇒" + name + "\n" +
  "会社名⇒" + companyName + "\n" +
  "メールアドレス⇒" + email + "\n" +
  "年齢⇒" + age + "\n" +
  "お問い合わせ内容⇒" + message;

  return confirm(summary);
}

let colors = ["blue", "red", "yellow", "gray"];
let idx = 0;

let myButtonElement = document.querySelector('#mybutton');
let myfooterElement = document.getElementById('myfooter');

myButtonElement.addEventListener('click', function() {
  myfooterElement.style.backgroundColor = colors[idx];
  idx = (idx + 1) % colors.length;
});
