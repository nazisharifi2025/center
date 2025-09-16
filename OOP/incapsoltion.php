<?php
// تعریف کلاس
class BankAccount {
    // متغیرهای خصوصی
    private $accountNumber;
    private $balance = 0;

    // متد برای تنظیم شماره حساب
    public function setAccountNumber($number) {
        $this->accountNumber = $number;
    }

    // متد برای دریافت شماره حساب (اختیاری)
    public function getAccountNumber() {
        return $this->accountNumber;
    }

    // متد برای دریافت موجودی
    public function getBalance() {
        return $this->balance;
    }

    // متد برای افزایش موجودی
    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
        }
    }

    // متد برای برداشت وجه
    public function withdraw($amount) {
        if ($amount > 0 && $amount <= $this->balance) {
            $this->balance -= $amount;
        } else {
            echo "موجودی کافی نیست یا مبلغ نامعتبر است.<br>";
        }
    }
}

// استفاده از کلاس
$account = new BankAccount();
$account->setAccountNumber("123457");
$account->deposit(500);
$account->withdraw(200);

$Shomarahesab = $account->getAccountNumber() . "<br>";
$Mojodnehaee =  $account->getBalance();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../src/output.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <div class="h-screen w-full bg-stone-200 flex gap-6 justify-center items-center text-4xl flex-col">
        <h1 class="p-4 bg-stone-400 text-white"> شماره حساب:<?php
        echo $Shomarahesab ;
        ?></h1>
        <h1  class="p-4 bg-stone-400 text-white">موجودی:<?php
        echo $Mojodnehaee ;
        ?></h1>
    </div>
</body>
</html>