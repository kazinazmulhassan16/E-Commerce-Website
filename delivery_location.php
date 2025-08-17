<?php
session_start();

// POST থেকে ডেলিভারি লোকেশন ডেটা সেশন এ সংরক্ষণ
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['division'] = $_POST['division'] ?? '';
    $_SESSION['district'] = $_POST['district'] ?? '';
    $_SESSION['thana'] = $_POST['thana'] ?? '';
    $_SESSION['address'] = $_POST['address'] ?? '';
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ডেলিভারি লোকেশন | Ki Lagbe</title>
  <style>
    * {
      box-sizing: border-box;
    }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f5f7fa;
      margin: 0;
      padding: 20px;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
      color: #2c3e50;
    }
    .container {
      background: #fff;
      padding: 30px 25px;
      border-radius: 10px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
      max-width: 480px;
      width: 100%;
    }
    h1 {
      margin-bottom: 25px;
      text-align: center;
      color: #34495e;
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    label {
      font-weight: 600;
      margin-bottom: 6px;
      display: block;
      color: #34495e;
    }
    select, textarea, button {
      padding: 10px 14px;
      font-size: 16px;
      border: 1.8px solid #ccc;
      border-radius: 8px;
      width: 100%;
      transition: border-color 0.3s ease;
      font-family: inherit;
    }
    select:focus, textarea:focus {
      outline: none;
      border-color: #2980b9;
      box-shadow: 0 0 6px #2980b9aa;
    }
    textarea {
      resize: vertical;
      min-height: 80px;
    }
    button {
      background-color: #2980b9;
      color: white;
      border: none;
      font-weight: 700;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    button:hover {
      background-color: #1c5980;
    }
    @media (max-width: 480px) {
      body {
        padding: 15px;
      }
      .container {
        padding: 20px 15px;
      }
    }
    /* ডাইনামিক অপশন ইনপুটের জন্য placeholder */
    option[disabled][selected] {
      color: #999;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>ডেলিভারি লোকেশন</h1>
    <form action="payment.php" method="post" id="deliveryForm">
      <div>
        <label for="division">বিভাগ:</label>
        <select name="division" id="division" required>
          <option value="" disabled selected>-- বিভাগ নির্বাচন করুন --</option>
          <option value="Barishal" <?= (isset($_SESSION['division']) && $_SESSION['division'] === 'Barishal') ? 'selected' : '' ?>>Barishal</option>
          <option value="Chattogram" <?= (isset($_SESSION['division']) && $_SESSION['division'] === 'Chattogram') ? 'selected' : '' ?>>Chattogram</option>
          <option value="Dhaka" <?= (isset($_SESSION['division']) && $_SESSION['division'] === 'Dhaka') ? 'selected' : '' ?>>Dhaka</option>
          <option value="Khulna" <?= (isset($_SESSION['division']) && $_SESSION['division'] === 'Khulna') ? 'selected' : '' ?>>Khulna</option>
          <option value="Mymensingh" <?= (isset($_SESSION['division']) && $_SESSION['division'] === 'Mymensingh') ? 'selected' : '' ?>>Mymensingh</option>
          <option value="Rajshahi" <?= (isset($_SESSION['division']) && $_SESSION['division'] === 'Rajshahi') ? 'selected' : '' ?>>Rajshahi</option>
          <option value="Rangpur" <?= (isset($_SESSION['division']) && $_SESSION['division'] === 'Rangpur') ? 'selected' : '' ?>>Rangpur</option>
          <option value="Sylhet" <?= (isset($_SESSION['division']) && $_SESSION['division'] === 'Sylhet') ? 'selected' : '' ?>>Sylhet</option>
        </select>
      </div>

      <div>
        <label for="district">জেলা:</label>
        <select name="district" id="district" required>
          <option value="" disabled selected>-- জেলা নির্বাচন করুন --</option>
        </select>
      </div>

      <div>
        <label for="thana">থানা/উপজেলা:</label>
        <select name="thana" id="thana" required>
          <option value="" disabled selected>-- থানা/উপজেলা নির্বাচন করুন --</option>
        </select>
      </div>

      <div>
        <label for="address">ঠিকানা:</label>
        <textarea name="address" id="address" required placeholder="বাড়ির ঠিকানা লিখুন..."><?= htmlspecialchars($_SESSION['address'] ?? '') ?></textarea>
      </div>

      <button type="submit">এগিয়ে যান ➡ </button>

      <div style="margin-top: 20px; background: #f1f1f1; padding: 15px; border-radius: 8px; font-size: 15px; color: #555;">
        <strong>📦 ডেলিভারি চার্জ সংক্রান্ত তথ্য:</strong>
        <ul style="margin-top: 10px; padding-left: 20px; line-height: 1.6;">
          <li>সারা বাংলাদেশে ডেলিভারি চার্জ <strong>১৩০ টাকা </strong>।</li>
          <li>১ কেজির বেশি হলে, <strong>প্রতি অতিরিক্ত কেজির জন্য ২০ টাকা</strong> করে যুক্ত হবে।</li>
        </ul>
      </div>
    </form>
  </div>

  <script>
    const districts = {
      Barishal: ['Barishal', 'Barguna', 'Bhola', 'Jhalokathi', 'Patuakhali', 'Pirojpur'],
      Chattogram: ['Bandarban', 'Brahmanbaria', 'Chandpur', 'Chattogram', 'Cox\'s Bazar', 'Feni', 'Khagrachhari', 'Lakshmipur', 'Noakhali', 'Rangamati', 'Cumilla'],
      Dhaka: ['Dhaka', 'Faridpur', 'Gazipur', 'Gopalganj', 'Kishoreganj', 'Madaripur', 'Manikganj', 'Munshiganj', 'Narayanganj', 'Narsingdi', 'Rajbari', 'Shariatpur', 'Tangail'],
      Khulna: ['Bagerhat', 'Chuadanga', 'Jashore', 'Jhenaidah', 'Khulna', 'Kushtia', 'Magura', 'Meherpur', 'Narail', 'Satkhira'],
      Mymensingh: ['Jamalpur', 'Mymensingh', 'Netrokona', 'Sherpur'],
      Rajshahi: ['Bogura', 'Joypurhat', 'Natore', 'Naogaon', 'Nawabganj', 'Pabna', 'Rajshahi', 'Sirajganj'],
      Rangpur: ['Dinajpur', 'Gaibandha', 'Kurigram', 'Lalmonirhat', 'Nilphamari', 'Panchagarh', 'Rangpur', 'Thakurgaon'],
      Sylhet: ['Habiganj', 'Moulvibazar', 'Sunamganj', 'Sylhet']
    };

    const thanas = {
        Bagerhat: ['Bagerhat Sadar', 'Chitalmari', 'Fakirhat', 'Kachua', 'Mollahat', 'Mongla', 'Rampal', 'Sarankhola'],
Bandarban: ['Bandarban Sadar', 'Lama', 'Naikhongchhari', 'Ruma', 'Thanchi'],
Barguna: ['Amtali', 'Bamna', 'Barguna Sadar', 'Patharghata', 'Taltali'],
Barishal: ['Agailjhara', 'Babuganj', 'Bakerganj', 'Barishal Sadar', 'Gournadi', 'Hizla', 'Mehendiganj', 'Muladi', 'Wazirpur'],
Bhola: ['Bhola Sadar', 'Borhanuddin', 'Char Fasson', 'Lalmohan', 'Manpura', 'Tazumuddin'],
Bogra: ['Adamdighi', 'Bogra Sadar', 'Dhunat', 'Dhupchanchia', 'Gabtali', 'Kahaloo', 'Nandigram', 'Sariakandi', 'Shajahanpur', 'Sherpur', 'Shibganj'],
Brahmanbaria: ['Akhaura', 'Ashuganj', 'Bancharampur', 'Brahmanbaria Sadar', 'Kasba', 'Nasirnagar', 'Sarail'],
Chandpur: ['Chandpur Sadar', 'Faridgonj', 'Haimchar', 'Haziganj', 'Kachua', 'Shahrasti'],
Chattogram: ['Anwara', 'Banshkhali', 'Boalkhali', 'Chandanaish', 'Fatikchhari', 'Hathazari', 'Lohagara', 'Mirsharai', 'Patiya', 'Rangunia', 'Raozan', 'Sandwip', 'Satkania', 'Sitakunda'],
Chuadanga: ['Alamdanga', 'Chuadanga Sadar', 'Damurhuda', 'Jibannagar'],
Cumilla: ['Barura', 'Brahmanpara', 'Chandina', 'Chauddagram', 'Cumilla Adarsha Sadar', 'Daudkandi', 'Debidwar', 'Laksam', 'Meghna', 'Muradnagar', 'Nangalkot', 'Titas'],
Dhaka: ['Dhamrai', 'Dhanmondi', 'Dohar', 'Gulshan', 'Keraniganj', 'Mirpur', 'Nawabganj', 'Savar'],
Dinajpur: ['Birampur', 'Birganj', 'Bochaganj', 'Chirirbandar', 'Dinajpur Sadar', 'Ghoraghat', 'Hakimpur', 'Kaharol', 'Khansama', 'Nawabganj', 'Parbatipur', 'Phulbari'],
Faridpur: ['Alfadanga', 'Bhanga', 'Boalmari', 'Faridpur Sadar', 'Madhukhali', 'Nagarkanda', 'Sadarpur', 'Saltha'],
Feni: ['Chhagalnaiya', 'Daganbhuiyan', 'Feni Sadar', 'Fulgazi', 'Parshuram'],
Gaibandha: ['Gaibandha Sadar', 'Gobindaganj', 'Palashbari', 'Phulchhari', 'Sadullapur', 'Saghata', 'Sundarganj'],
Gazipur: ['Gazipur Sadar', 'Kaliakair', 'Kaliganj', 'Kapasia', 'Sreepur'],
Gopalganj: ['Gopalganj Sadar', 'Kashiani', 'Kotalipara', 'Tungipara'],
Habiganj: ['Ajmiriganj', 'Bahubal', 'Baniachong', 'Chunarughat', 'Habiganj Sadar', 'Lakhai', 'Madhabpur'],
Jamalpur: ['Baksiganj', 'Dewanganj', 'Islampur', 'Jamalpur Sadar', 'Madarganj', 'Melandaha', 'Sarishabari'],
Jashore: ['Abhaynagar', 'Bagherpara', 'Chaugachha', 'Jashore Sadar', 'Keshabpur', 'Manirampur', 'Sharsha'],
Jhalokati: ['Jhalokati Sadar', 'Kathalia', 'Nalchity', 'Rajapur'],
Jhenaidah: ['Harinakunda', 'Jhenaidah Sadar', 'Kaliganj', 'Kotchandpur', 'Shailkupa'],
Joypurhat: ['Akkelpur', 'Joypurhat Sadar', 'Kalai', 'Khetlal', 'Panchbibi'],
Khagrachhari: ['Dighinala', 'Guimara', 'Khagrachhari Sadar', 'Lakshmichhari', 'Manikchhari', 'Panchhari', 'Ramgarh', 'Rangamati'],
Khulna: ['Batiaghata', 'Dacope', 'Dighalia', 'Dumuria', 'Khulna Sadar', 'Koyra', 'Paikgachha', 'Phultala', 'Rupsa', 'Terokhada'],
Kishoreganj: ['Bajitpur', 'Bhairab', 'Hossainpur', 'Itna', 'Katiadi', 'Karimganj', 'Kishoreganj Sadar', 'Kuliarchar', 'Mithamain', 'Pakundia'],
Kurigram: ['Bhurungamari', 'Char Rajibpur', 'Chilmari', 'Kurigram Sadar', 'Nageshwari', 'Phulbari', 'Rajarhat', 'Rowmari', 'Ulipur'],
Kushtia: ['Bheramara', 'Khoksa', 'Kumarkhali', 'Kushtia Sadar', 'Mirpur'],
Lakshmipur: ['Lakshmipur Sadar', 'Raipur', 'Ramganj'],
Lalmonirhat: ['Aditmari', 'Hatibandha', 'Kaliganj', 'Lalmonirhat Sadar', 'Patgram'],
Madaripur: ['Kalkini', 'Madaripur Sadar', 'Rajoir'],
Magura: ['Magura Sadar', 'Mohammadpur', 'Shalikha', 'Sreepur'],
Manikganj: ['Daulatpur', 'Gailtala', 'Manikganj Sadar', 'Saturia', 'Shivalaya', 'Singair'],
Meherpur: ['Gangni', 'Meherpur Sadar', 'Mujibnagar'],
Moulvibazar: ['Barlekha', 'Kamalganj', 'Kulaura', 'Moulvibazar Sadar', 'Rajnagar', 'Sreemangal'],
Munshiganj: ['Lohajang', 'Munshiganj Sadar', 'Sirajdikhan', 'Sreenagar', 'Tongibari'],
Mymensingh: ['Bhaluka', 'Fulbaria', 'Gaffargaon', 'Gauripur', 'Ishwarganj', 'Mymensingh Sadar', 'Muktagachha', 'Nandail', 'Trishal'],
Narail: ['Kalia', 'Lohagara', 'Narail Sadar'],
Narayanganj: ['Bandar', 'Narayanganj Sadar', 'Rupganj', 'Sonargaon'],
Narsingdi: ['Belabo', 'Monohardi', 'Narsingdi Sadar', 'Palash', 'Raipura'],
Natore: ['Bagatipara', 'Baraigram', 'Natore Sadar', 'Gurudaspur', 'Lalpur', 'Singra'],
Netrokona: ['Atpara', 'Barhatta', 'Dharmapasha', 'Durgapur', 'Kalmakanda', 'Kendua', 'Mohanganj', 'Netrokona Sadar', 'Purbadhala'],
Nilphamari: ['Dimla', 'Domar', 'Jaldhaka', 'Kishoreganj', 'Nilphamari Sadar', 'Saidpur'],
Noakhali: ['Chatkhil', 'Companiganj', 'Hatiya', 'Kabirhat', 'Noakhali Sadar', 'Sonaimuri'],
Pabna: ['Atgharia', 'Bera', 'Bhangura', 'Chatmohar', 'Faridpur', 'Ishwardi', 'Pabna Sadar', 'Santhia', 'Sujanagar'],
Panchagarh: ['Atwari', 'Boda', 'Debiganj', 'Panchagarh Sadar', 'Tetulia'],
Patuakhali: ['Bauphal', 'Dashmina', 'Dumki', 'Galachipa', 'Kalapara', 'Mirzaganj', 'Patuakhali Sadar', 'Rangabali'],
Pirojpur: ['Bhandaria', 'Indurkani', 'Kawkhali', 'Mathbaria', 'Nazirpur', 'Nesarabad', 'Pirojpur Sadar', 'Zianagar'],
Rajbari: ['Baliakandi', 'Goalanda', 'Kalukhali', 'Pangsha', 'Rajbari Sadar'],
Rajshahi: ['Bagha', 'Bagmara', 'Charghat', 'Durgapur', 'Godagari', 'Mohanpur', 'Paba', 'Puthia', 'Rajshahi Sadar', 'Tanore'],
Rangamati: ['Bagaichhari', 'Barkal', 'Belaichhari', 'Juraichhari', 'Kaptai', 'Kawkhali', 'Langadu', 'Naniarchar', 'Rangamati Sadar', 'Ruma'],
Rangpur: ['Badarganj', 'Gangachhara', 'Kaunia', 'Mithapukur', 'Pirgachha', 'Rangpur Sadar', 'Taraganj', 'Thakurgaon'],
Satkhira: ['Assasuni', 'Debhata', 'Kalaroa', 'Satkhira Sadar', 'Shyamnagar', 'Tala'],
Shariatpur: ['Bakchar', 'Bhedarganj', 'Damudya', 'Naria', 'Shariatpur Sadar', 'Zajira'],
Sherpur: ['Nalitabari', 'Nakla', 'Sherpur Sadar', 'Sreebardi'],
Sirajganj: ['Belkuchi', 'Chauhali', 'Raiganj', 'Shahjadpur', 'Sirajganj Sadar', 'Tarash', 'Ullahpara'],
Sunamganj: ['Bishwamvarpur', 'Chhatak', 'Dakshin Sunamganj', 'Derai', 'Dharamapasha', 'Jagannathpur', 'Jamalganj', 'Shalla', 'Sullah', 'Sunamganj Sadar', 'Tahirpur'],
Sylhet: ['Beanibazar', 'Bishwanath', 'Companiganj', 'Gowainghat', 'Jaintiapur', 'Kanaighat', 'Sylhet Sadar', 'Zakiganj'],
Tangail: ['Bhuapur', 'Delduar', 'Dhanbari', 'Ghatail', 'Gopalpur', 'Kalihati', 'Madhupur', 'Mirzapur', 'Nagarpur', 'Sakhipur', 'Tangail Sadar'],
Thakurgaon: ['Baliadangi', 'Haripur', 'Pirganj', 'Ranisankail', 'Thakurgaon Sadar'],

    };

    const divisionSelect = document.getElementById('division');
    const districtSelect = document.getElementById('district');
    const thanaSelect = document.getElementById('thana');

    function clearSelect(select) {
      select.innerHTML = '<option value="" disabled selected>-- নির্বাচন করুন --</option>';
    }

    function populateDistricts(selectedDivision, selectedDistrict = null) {
      clearSelect(districtSelect);
      clearSelect(thanaSelect);
      if (selectedDivision && districts[selectedDivision]) {
        districts[selectedDivision].forEach(district => {
          const option = document.createElement('option');
          option.value = district;
          option.textContent = district;
          if (district === selectedDistrict) option.selected = true;
          districtSelect.appendChild(option);
        });
      }
    }

    function populateThanas(selectedDistrict, selectedThana = null) {
      clearSelect(thanaSelect);
      if (selectedDistrict && thanas[selectedDistrict]) {
        thanas[selectedDistrict].forEach(thana => {
          const option = document.createElement('option');
          option.value = thana;
          option.textContent = thana;
          if (thana === selectedThana) option.selected = true;
          thanaSelect.appendChild(option);
        });
      }
    }

    // পেজ লোড হওয়ার সময় পূর্বের সেশন ভ্যালু থেকে সিলেক্ট করা থাকলে ফিলাপ
    document.addEventListener('DOMContentLoaded', () => {
      const savedDivision = "<?= addslashes($_SESSION['division'] ?? '') ?>";
      const savedDistrict = "<?= addslashes($_SESSION['district'] ?? '') ?>";
      const savedThana = "<?= addslashes($_SESSION['thana'] ?? '') ?>";

      if (savedDivision) {
        divisionSelect.value = savedDivision;
        populateDistricts(savedDivision, savedDistrict);
      }
      if (savedDistrict) {
        populateThanas(savedDistrict, savedThana);
      }
    });

    divisionSelect.addEventListener('change', () => {
      populateDistricts(divisionSelect.value);
    });

    districtSelect.addEventListener('change', () => {
      populateThanas(districtSelect.value);
    });
  </script>
</body>
</html>
