<?php
include 'header.php';
require_once 'connection.php'; 

$successMessage = '';
$errorMessage = '';


if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $name      = trim($_POST["name"] ?? '');
  $phone     = trim($_POST["phone"] ?? '');
  $state     = trim($_POST["state"] ?? '');
  $district  = trim($_POST["district"] ?? '');
  $area      = trim($_POST["area"] ?? '');
  $latitude  = trim($_POST["latitude"] ?? '');
  $longitude = trim($_POST["longitude"] ?? '');
  $otp       = trim($_POST["otp"] ?? '');
  $password  = trim($_POST["password"] ?? '');  

  
  if ($name && $phone && $state && $district && $area && $latitude && $longitude && $otp && $password) {
    try {
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);  

      
      $sql = "INSERT INTO employer_reg 
              (name, phone, state, district, area, latitude, longitude, otp, password)
              VALUES 
              (:name, :phone, :state, :district, :area, :latitude, :longitude, :otp, :password)";

      $stmt = $pdo->prepare($sql);

      
      $stmt->bindParam(':name', $name);
      $stmt->bindParam(':phone', $phone);
      $stmt->bindParam(':state', $state);
      $stmt->bindParam(':district', $district);
      $stmt->bindParam(':area', $area);
      $stmt->bindParam(':latitude', $latitude);
      $stmt->bindParam(':longitude', $longitude);
      $stmt->bindParam(':otp', $otp);
      $stmt->bindParam(':password', $hashedPassword);  

      if ($stmt->execute()) {
        $successMessage = "✅ Employer Registered Successfully!";
      } else {
        $errorMessage = "❌ Failed to register employer.";
      }

    } catch (PDOException $e) {
      $errorMessage = "❌ Database error: " . $e->getMessage();
    }
  } else {
    $errorMessage = "❌ Please fill in all required fields.";
  }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Employer Registration Form</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5.3 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
  
  body {
    background: linear-gradient(to right, #e0e7ff, #f2f4f8);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    color: #333;
  }

  
  .form-container {
    max-width: 700px;
    margin: 60px auto;
    padding: 40px;
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
    transition: box-shadow 0.3s ease-in-out, transform 0.2s ease;
  }

  .form-container:hover {
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.12);
    transform: translatitudeeY(-3px);
  }

  
  .form-container h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #2c3e50;
    font-size: 28px;
    font-weight: 700;
  }

  
  .form-container input[type="text"],
  .form-container input[type="email"],
  .form-container input[type="password"],
  .form-container textarea,
  .form-container select {
    width: 100%;
    padding: 12px 16px;
    margin-bottom: 20px;
    border: 1px solid #d1d9e6;
    border-radius: 8px;
    background-color: #f9fafc;
    font-size: 16px;
    transition: all 0.2s ease-in-out;
  }

  .form-container input:focus,
  .form-container textarea:focus,
  .form-container select:focus {
    border-color: #4c8bf5;
    background-color: #fff;
    box-shadow: 0 0 0 3px rgba(76, 139, 245, 0.2);
    outline: none;
  }

  
  .form-container button {
    display: inline-block;
    background-color: #4c8bf5;
    color: #fff;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  .form-container button:hover {
    background-color: #336ee4;
  }

  
  .form-container label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #495057;
  }

  
  @media (max-width: 768px) {
    .form-container {
      padding: 30px 20px;
    }
  }
</style>

</head>
<body>
  <div class="container">
    <div class="form-container">
      <h3 class="text-center mb-4">Employer Registration</h3>

      <?php if (!empty($successMessage)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($successMessage); ?></div>
      <?php elseif (!empty($errorMessage)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div>
      <?php endif; ?>

      <form method="POST" id="employerForm" action="">
        
        <div class="mb-3">
          <label for="name" class="form-label">Name</label>
          <input type="text" class="form-control" id="name" name="name" required>
        </div>

        
        <div class="mb-3">
          <label for="phone" class="form-label">Phone No</label>
          <input type="tel" class="form-control" id="phone" name="phone" pattern="[0-9]{10}" required>
        </div>

        
        <div class="mb-3">
          <label for="state" class="form-label">State</label>
          <select class="form-select" id="state" name="state" required>
            <option value="">-- Select State --</option>
          </select>
        </div>

        
        <div class="mb-3">
          <label for="district" class="form-label">District</label>
          <select class="form-select" id="district" name="district" required>
            <option value="">-- Select District --</option>
          </select>
        </div>

        
        <div class="mb-3">
          <label for="area" class="form-label">Area / Village</label>
          <input type="text" class="form-control" id="area" name="area" required>
        </div>

      
        <div class="mb-3">
          <label for="latitude" class="form-label">Latitude</label>
          <input type="text" class="form-control" id="latitude" name="latitude" required>
        </div>

        
        <div class="mb-3">
          <label for="longitude" class="form-label">Longitude</label>
          <input type="text" class="form-control" id="longitude" name="longitude" required>
        </div>

        <div class="mb-3">
          <label for="Password" class="form-label">Password</label>
          <input type="text" class="form-control" id="password" name="password" required>
        </div>

        
        <div class="mb-3">
          <label for="otp" class="form-label">OTP</label>
          <input type="text" class="form-control" id="otp" name="otp" required>
        </div>

        
        <button type="submit" class="btn btn-primary w-100">REGISTER</button>
      </form>
    </div>
  </div>



<!-- jQuery and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const stateDistricts = {
    "Maharashtra": ["Mumbai", "Pune", "Nagpur", "Thane", "Nashik", "Aurangabad", "Solapur", "Kolhapur", "Jalna", "Akola", "Amravati", "Dhule", "Nanded", "Buldhana", "Parbhani", "Latur", "Washim", "Yavatmal", "Wardha", "Gadchiroli", "Chandrapur", "Raigad", "Ratnagiri", "Sindhudurg", "Palghar", "Beed", "Osmanabad", "Satara", "Sangli", "Jalgaon", "Bhandara", "Gondia", "Hingoli", "Buldhana"],
    "Karnataka": ["Bengaluru", "Mysuru", "Mangalore", "Hubli", "Belgaum", "Tumkur", "Davangere", "Gulbarga", "Bellary", "Udupi", "Chitradurga", "Hassan", "Kodagu", "Chikmagalur", "Kolar", "Mandya", "Raichur", "Bidar", "Bijapur", "Bagalkot", "Dharwad", "Haveri", "Yadgir"],
    "Tamil Nadu": ["Chennai", "Madurai", "Coimbatore", "Tiruchirappalli", "Salem", "Vellore", "Tirunelveli", "Erode", "Thanjavur", "Dindigul", "Kanyakumari", "Karur", "Namakkal", "Krishnagiri", "Sivaganga", "Virudhunagar", "Thoothukudi", "Ramanathapuram", "Nagapattinam", "Pudukkottai"],
    "Delhi": ["Central Delhi", "South Delhi", "North Delhi", "East Delhi", "West Delhi"],
    "Uttar Pradesh": ["Lucknow", "Kanpur", "Varanasi", "Agra", "Allahabad", "Ghaziabad", "Meerut", "Bareilly", "Aligarh", "Moradabad", "Saharanpur", "Firozabad", "Jhansi", "Rampur", "Muzaffarnagar", "Bijnor", "Gorakhpur", "Azamgarh", "Shahjahanpur", "Bahraich", "Sitapur"],
    "Gujarat": ["Ahmedabad", "Surat", "Vadodara", "Rajkot", "Bhavnagar", "Jamnagar"],
    "West Bengal": ["Kolkata", "Howrah", "Durgapur", "Asansol", "Siliguri", "Darjeeling"],
    "Rajasthan": ["Jaipur", "Jodhpur", "Udaipur", "Kota", "Ajmer", "Bikaner", "Bhilwara", "Alwar", "Sikar", "Pali", "Chittorgarh", "Jaisalmer", "Barmer", "Jhunjhunu", "Dausa", "Bharatpur"],
    "Kerala": ["Thiruvananthapuram", "Kochi", "Kozhikode", "Thrissur", "Alappuzha", "Kannur"],
    "Madhya Pradesh": ["Bhopal", "Indore", "Gwalior", "Jabalpur", "Ujjain", "Sagar"],
    "Punjab": ["Amritsar", "Ludhiana", "Jalandhar", "Patiala", "Bathinda", "Mohali", "Fatehgarh Sahib", "Hoshiarpur", "Ropar", "Sangrur", "Moga", "Faridkot", "Muktsar"],
    "Haryana": ["Gurugram", "Faridabad", "Panipat", "Ambala", "Hisar", "Karnal"],
    "Bihar": ["Patna", "Gaya", "Bhagalpur", "Muzaffarpur", "Darbhanga", "Purnia", "Munger", "Sasaram", "Siwan", "Chapra", "Arrah", "Bettiah", "Motihari", "Begusarai", "Katihar", "Nalanda", "Vaishali", "Samastipur"],
    "Odisha": ["Bhubaneswar", "Cuttack", "Rourkela", "Puri", "Sambalpur", "Berhampur"],
    "Jharkhand": ["Ranchi", "Jamshedpur", "Dhanbad", "Bokaro", "Deoghar", "Hazaribagh","khuti","lohardaga","palamu","garhwa","gumla","simdega","west singhbhum","east singhbhum", "Koderma", "Chatra", "Pakur", "Sahebgang", "Godda", "Dumka", "Giridih", "Latehar", "Ramgarh", "Seraikela-Kharsawan"],
    "Chhattisgarh": ["Raipur", "Bilaspur", "Durg", "Korba", "Rajnandgaon", "Jagdalpur"],
    "Assam": ["Guwahati", "Silchar", "Dibrugarh", "Jorhat", "Tezpur", "Nagaon"],
    "Telangana": ["Hyderabad", "Warangal", "Nizamabad", "Karimnagar", "Khammam", "Mahbubnagar"],
    "Andhra Pradesh": ["Visakhapatnam", "Vijayawada", "Guntur", "Nellore", "Kurnool", "Rajahmundry"],
    "Goa": ["North Goa", "South Goa"],
    "Uttarakhand": ["Dehradun", "Haridwar", "Nainital", "Almora", "Pauri", "Rudrapur"],
    "Himachal Pradesh": ["Shimla", "Manali", "Dharamshala", "Solan", "Mandi", "Kullu"],
    "Tripura": ["Agartala", "Dharmanagar", "Udaipur", "Kailashahar", "Ambassa", "Belonia"],
    "Meghalaya": ["Shillong", "Tura", "Jowai", "Nongpoh", "Baghmara", "Williamnagar"],
    "Manipur": ["Imphal", "Thoubal", "Bishnupur", "Churachandpur", "Senapati", "Ukhrul"],
    "Nagaland": ["Kohima", "Dimapur", "Mokokchung", "Tuensang", "Wokha", "Zunheboto"],
    "Mizoram": ["Aizawl", "Lunglei", "Champhai", "Serchhip", "Kolasib", "Lawngtlai"],
    "Sikkim": ["Gangtok", "Namchi", "Gyalshing", "Mangan", "Pakyong", "Ravangla"],
    "Arunachal Pradesh": ["Itanagar", "Tawang", "Pasighat", "Naharlagun", "Bomdila", "Ziro"],
    "Puducherry": ["Puducherry", "Karaikal", "Mahe", "Yanam"],
    "Jammu & Kashmir": ["Srinagar", "Jammu", "Anantnag", "Baramulla", "Udhampur", "Kupwara"],
    "Ladakh": ["Leh", "Kargil"]
  };

  $(document).ready(function () {
    const $state = $('#state');
    const $district = $('#district');

    
    Object.keys(stateDistricts).forEach(state => {
      $state.append(new Option(state, state));
    });

    
    $state.on('change', function () {
      const selectedState = $(this).val();
      const districts = stateDistricts[selectedState] || [];

      $district.empty().append('<option value="">-- Select District --</option>');
      districts.forEach(district => {
        $district.append(new Option(district, district));
      });
    });
  });
</script>
<?php include 'footer.php'?>
</body>
</html>
