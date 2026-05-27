<?php
include 'header.php';
require_once 'connection.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jobType  = trim($_POST['jobType'] ?? '');
    $skills   = trim($_POST['skills'] ?? '');
    $name     = trim($_POST['name'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $state    = trim($_POST['state'] ?? '');
    $district = trim($_POST['district'] ?? '');
    $area     = trim($_POST['area'] ?? '');
    $otp      = trim($_POST['otp'] ?? '');

    try {
        $stmt = $pdo->prepare("
            INSERT INTO labour_reg (job_type, skills, name, phone, state, district, area, otp)
            VALUES (:jobType, :skills, :name, :phone, :state, :district, :area, :otp)
        ");

        $stmt->bindParam(':jobType', $jobType);
        $stmt->bindParam(':skills', $skills);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':state', $state);
        $stmt->bindParam(':district', $district);
        $stmt->bindParam(':area', $area);
        $stmt->bindParam(':otp', $otp);

        if ($stmt->execute()) {
            echo "<script>alert('✅ Registration Submitted Successfully!');</script>";
        } else {
            echo "<script>alert('Failed to submit registration.');</script>";
        }
    } catch (PDOException $e) {
        $errorMessage = 'Database Error: ' . $e->getMessage();
        echo "<script>alert(" . json_encode($errorMessage) . ");</script>";
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Labour Registration Form</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
  body {
    background: linear-gradient(to right, #f8f9fa, #e9ecef);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
    margin: 0;
    padding: 0;
  }

  .form-container {
    max-width: 700px;
    margin: 50px auto;
    padding: 40px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease-in-out;
  }

  .form-container:hover {
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
  }

  h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #343a40;
  }

  input[type="text"],
  input[type="email"],
  input[type="password"],
  textarea,
  select {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 20px;
    border: 1px solid #ced4da;
    border-radius: 8px;
    background-color: #f1f3f5;
    font-size: 16px;
    transition: 0.2s ease-in-out;
  }

  input:focus,
  textarea:focus,
  select:focus {
    outline: none;
    border-color: #80bdff;
    background-color: #fff;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
  }

  button {
    display: inline-block;
    background-color: #007bff;
    color: #fff;
    padding: 12px 25px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
  }

  button:hover {
    background-color: #0056b3;
  }

  .mic-btn {
    background-color: #dc3545;
    color: white;
    border: none;
    border-radius: 50%;
    padding: 10px;
    cursor: pointer;
    margin-left: 10px;
    box-shadow: 0 4px 10px rgba(220, 53, 69, 0.4);
    transition: transform 0.2s, background-color 0.3s;
  }

  .mic-btn:hover {
    background-color: #c82333;
    transform: scale(1.1);
  }

  .form-group {
    position: relative;
    margin-bottom: 20px;
  }

  label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #495057;
  }
</style>

</head>
<body>

<div class="container">
  <div class="form-container">
    <h3 class="text-center mb-4">Labour Registration </h3>
    <form id="labourForm" method="POST" action="index.php">

        <div class="mb-3">
      <label for="jobType" class="form-label">Job Type</label>
      <select class="form-select" id="jobType" name="jobType" required>
        <option value="">-- Select Job Type --</option>
      </select>
    </div>

    <div class="mb-3">
      <label for="skills" class="form-label">Skills</label>
      <input type="text" class="form-control" id="skills" name="skills" readonly required>
    </div>


      <div class="mb-3">
        <label for="name" class="form-label">Name
          <button type="button" class="mic-btn" onclick="startVoiceInput()">🎤</button>
        </label>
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

      <!-- <div class="mb-3">
        <label for="address" class="form-label">Address</label>
        <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
      </div> -->

      <div class="mb-3">
        <label for="otp" class="form-label">OTP</label>
        <input type="text" class="form-control" id="otp" name="otp" required>
      </div>

      <button type="submit" class="btn btn-primary w-100">REGISTER</button>
    </form>
  </div>
</div>

<!-- Bootstrap & jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- JavaScript -->
<script>
  const stateDistricts = {
  "Maharashtra": ["Mumbai", "Pune", "Nagpur", "Thane", "Nashik", "Aurangabad"],
    "Karnataka": ["Bengaluru", "Mysuru", "Mangalore", "Hubli", "Belgaum", "Tumkur","Bengaluru rural","Bengaluru Urban","Chikkaballapura","Chitradurga","Davangere","Dharwad","Hassan","haveri","kolar","Mandya","Mysuru","Ramanagara","Tumakuru","Udupi","Uttara Kannada","Yadgir"],
    "Tamil Nadu": ["Chennai", "Madurai", "Coimbatore", "Tiruchirappalli", "Salem", "Vellore","Tirunelveli","Thoothukudi","Kanyakumari","Dindigul","Erode","Krishnagiri","Namakkal","Nilgiris","Pudukkottai","Ramanathapuram","Sivaganga","Thanjavur","Theni","Tiruvallur","Tiruvannamalai","Virudhunagar"],
    "Delhi": ["Central Delhi", "South Delhi", "North Delhi", "East Delhi", "West Delhi","New Delhi","North East Delhi","North west Delhi","South East Delhi","South West Delhi"],
    "Uttar Pradesh": ["Lucknow", "Kanpur", "Varanasi", "Agra", "Allahabad", "Ghaziabad","Meerut","Aligarh","Bareilly","Moradabad","Firozabad","Saharanpur","jhansi","Mathura","Muzaffarnagar","Rampur","Bijnor","Bulandshahr","Gorakhpur","Azamgarh","Faizabad","Sultanpur","Raebareli","Unnao","Sitapur","Shahjahanpur","Hardoi","Lakhimpur kheri","Basti","Gonda","Bahraich","Barabanki","Sant Kabir Nagar","Deoria","Mau","Ballia","Jaunpur","Pratapgarh","Mirzapur","Sonbhadra","Chandauli","Ghazipur","Bhadohi","Kushinagar","Hapur"],
    "Gujarat": ["Ahmedabad", "Surat", "Vadodara", "Rajkot", "Bhavnagar", "Jamnagar","Gandhinagar","Anand","Kutch","Patan","Mehsana","Navsari","Porbandar","Junagarh","Narmada","Dahod","Panchmahal","Bharuch","Kheda","Surendranagar","Gir Somnath","Morbi","Diu","Daman"],
    "West Bengal": ["Kolkata", "Howrah", "Durgapur", "Asansol", "Siliguri", "Darjeeling","Bardhaman","Malda","Murshidabad","Birbhum","Nadia","North 24 Parganas","South 24 Parganas","Hooghly","Purulia","Bankura","Paschim Medinipur","Purba Medinipur","Jalpaiguri","Cooch Behar","Alipurduar","Uttar Dinajpur","Dakshin Dinajpur"],
    "Rajasthan": ["Jaipur", "Jodhpur", "Udaipur", "Kota", "Ajmer", "Bikaner","Sikar","Bhilwara","Churu","Dausa","Jhunjhunu","Nagaur","Pali","Rajsamand", "Sawai Madhopur","Tonk","Barmer","Banswara","Dholpur","Jaisalmer","Jhalawar","Karauli","Sirohi","Alwar","Bharatpur"],
    "Kerala": ["Thiruvananthapuram", "Kochi", "Kozhikode", "Thrissur", "Alappuzha", "Kannur","Kollam","Palakkad","Malappuram","Kottayam","Idukki","Pathanamthitta","Wayanad","Ernakulam","Kasargod",],
    "Madhya Pradesh": ["Bhopal", "Indore", "Gwalior", "Jabalpur", "Ujjain", "Sagar","Ratlam","Dewas","Khargone","Khandwa","Betul","Hoshangabad","Sehore","Shivpuri","Chhindwara","Balaghat","Mandla","Dindori","Rewa","Satna","Sidhi","Singrauli","Panna","Chhatarpur","Tikamgarh","Damoh","sagar","Narsinghpur","Jabalpur","Kathi","Seoni","Mandla","Balaghat","Chhindwara","Betul","Hoshangabad","Sehore","Rajgarh","Biaora","Shivpuri","Guna","Ashoknagar","Datia","Bhind","Morena"],
    "Punjab": ["Amritsar", "Ludhiana", "Jalandhar", "Patiala", "Bathinda", "Mohali","Hoshiarpur", "Ropar", "Sangrur", ""],
    "Haryana": ["Gurugram", "Faridabad", "Panipat", "Ambala", "Hisar", "Karnal", "Yamunanagar", "Rohtak", "Sonipat", "Fatehabad", "Sirsa", "Jhajjar", "Rewari", "Mahendragarh", "Palwal", "Kaithal", "Kurukshetra", "jind", "Fatehgarh Sahib", "Charkhi Dadri", ],
    "Bihar": ["Patna", "Gaya", "Bhagalpur", "Muzaffarpur", "Darbhanga", "Purnia", "Siwan", "Chapra", "Arrah", "Bettiah", "Motihari", "Begusarai", "Katihar", "Nalanda", "Vaishali", "Samastipur", "Munger", "Sasaram", "Bihar sharif", "Buxar", "Kishanganj", "Khagaria", "Madhepura", "Supaul", "Sitamarhi", "Sheohar", "Gopalganj", "Saran", ""],
    "Odisha": ["Bhubaneswar", "Cuttack", "Rourkela", "Puri", "Sambalpur", "Berhampur", "Balasore", "Bargarh", "Kendrapara", "Kalahandi", "Koraput", "Nabarangpur", "Nuapada", "Rayagada", "Sundargarh", "Angul", "Dhenkanal", "Jharsuguda", "Mayurbhanj", "Ganjam", "Jajpur", "Keonjhar", "Boudh", "Nayagarh", "Subarnapur", "Gajapati", "Deogarh", "Bolangir", "kandhamal", "Jagatsinghpur", "Cuttack", "Khurda", ""],
    "Jharkhand": ["Ranchi", "Jamshedpur", "Dhanbad", "Bokaro", "Deoghar", "Hazaribagh","khuti","lohardaga","palamu","garhwa","gumla","simdega","west singhbhum","east singhbhum","Ramgarh","Chatra","koderma","Giridih","Dumka","Pakur","Sahebganj","Godda","Jamtara"],
    "Chhattisgarh": ["Raipur", "Bilaspur", "Durg", "Korba", "Rajnandgaon", "Jagdalpur", "Dantewada", "Kanker", "Sukma", "Bijapur", "Narayanpur", "Balod", "Bemetara", "Dhamtari", "Mahasamund", "Gariaband", "Janjgir-Champa", "Korba", "Raigarh", "Surguja", "Balrampur-Ramanujganj"],
    "Assam": ["Guwahati", "Silchar", "Dibrugarh", "Jorhat", "Tezpur", "Nagaon", "Barpeta", "Goalpara", "Bongaigaon", "Tinsukia", "Dhubri", "Hailakandi", "Karimganj", "Cachar"],
    "Telangana": ["Hyderabad", "Warangal", "Nizamabad", "Karimnagar", "Khammam", "Mahbubnagar", "Rangareddy", "Medak", "Nalgonda", "Adilabad", "Medchal-Malkajgiri", "Suryapet", "Nagarkurnool", "Jogulamba Gadwal"],
    "Andhra Pradesh": ["Visakhapatnam", "Vijayawada", "Guntur", "Nellore", "Kurnool", "Rajahmundry", "Tirupati", "Anantapur", "Chittoor", "Kadapa", "Srikakulam", "Vizianagaram", "Prakasam", "Krishna"],
    "Goa": ["North Goa", "South Goa", "panaji", "Margao", "Mapusa", "Ponda", "Bicholim", "Sanguem", "Canacona", "Quepem", "Sattari", "Tiswadi"],
    "Uttarakhand": ["Dehradun", "Haridwar", "Nainital", "Almora", "Pauri", "Rudrapur", "Haldwani", "Roorkee", "Kashipur", "Rishikesh", "Mussorie", "Tehri", "Pithoragarh", "Champwat", "Bageshwar", "Udham Singh Nagar", "Chamoli", "Uttarkashi"],
    "Himachal Pradesh": ["Shimla", "Manali", "Dharamshala", "Solan", "Mandi", "Kullu", "Hamirpur", "Bilaspur", "Kinnaur", "Lahaul-Spiti", "Sirmaur", "Una"],
    "Tripura": ["Agartala", "Dharmanagar", "Udaipur", "Kailashahar", "Ambassa", "Belonia", "Khowai", "Teliamura", "Sabroom", "Jirania", "Ranirbazar", "Sonamura"],
    "Meghalaya": ["Shillong", "Tura", "Jowai", "Nongpoh", "Baghmara", "Williamnagar", "Resubelpara", "Bishnupur", "Mawkyrwat", "Nongstoin", "Khliehriat", "Mairang"],
    "Manipur": ["Imphal", "Thoubal", "Bishnupur", "Churachandpur", "Senapati", "Ukhrul", "Tamenglong", "Chandel", "Jiribam", "Kakching"],
    "Nagaland": ["Kohima", "Dimapur", "Mokokchung", "Tuensang", "Wokha", "Zunheboto"],
    "Mizoram": ["Aizawl", "Lunglei", "Champhai", "Serchhip", "Kolasib", "Lawngtlai"],
    "Sikkim": ["Gangtok", "Namchi", "Gyalshing", "Mangan", "Pakyong", "Ravangla"],
    "Arunachal Pradesh": ["Itanagar", "Tawang", "Pasighat", "Naharlagun", "Bomdila", "Ziro"],
    "Puducherry": ["Puducherry", "Karaikal", "Mahe", "Yanam"],
    "Jammu & Kashmir": ["Srinagar", "Jammu", "Anantnag", "Baramulla", "Udhampur", "Kupwara"],
    "Ladakh": ["Leh", "Kargil", "Nubra", "Zanskar", "Sham", "Drass", "Khaltsi",]
  };

  $(document).ready(function () {
    const stateDropdown = $('#state');
    const districtDropdown = $('#district');

    Object.keys(stateDistricts).forEach(state => {
      stateDropdown.append(new Option(state, state));
    });

    stateDropdown.on('change', function () {
      const selectedState = $(this).val();
      const districts = stateDistricts[selectedState] || [];

      districtDropdown.empty().append('<option value="">-- Select District --</option>');
      districts.forEach(d => {
        districtDropdown.append(new Option(d, d));
      });
    });
  });

  function startVoiceInput() {
    const recognition = new (window.SpeechRecognition || window.webkitSpeechRecognition)();
    recognition.lang = 'en-IN';
    recognition.interimResults = false;
    recognition.maxAlternatives = 1;

    recognition.start();

    recognition.onresult = function (event) {
      const result = event.results[0][0].transcript;
      $('#name').val(result);
    };

    recognition.onerror = function (event) {
      alert("Voice input error: " + event.error);
    };
  }

  
  const jobTypeSkills = {
    "Electrician": ["Wiring", "Circuit Repair", "Safety Compliance", "Blueprint Reading"],
    "Plumber": ["Pipe Fitting", "Leak Repair", "Drainage Systems", "Water Supply Maintenance"],
    "Carpenter": ["Wood Cutting", "Furniture Making", "Blueprint Reading", "Measuring"],
    "Mason": ["Bricklaying", "Cement Mixing", "Plastering", "Construction Safety"],
    "Painter": ["Wall Painting", "Surface Preparation", "Color Mixing", "Finishing"],
    "Welder": ["Arc Welding", "MIG Welding", "Blueprint Reading", "Metal Cutting"],
    "Gardener": ["Plant Care", "Trimming", "Landscaping", "Fertilizing"],
    "Housekeeper": ["Cleaning", "Laundry", "Dusting", "Sanitizing"],
    "Driver": ["Vehicle Operation", "Navigation", "Traffic Rules", "Basic Maintenance", "Safety", "Two-Wheeler", "Four-Wheeler"],
    "Cook": ["Indian Cooking", "Chopping", "Hygiene", "Meal Planning", "Food safety", "Food Presentation", "Chinese Cooking", "Continental Cooking", "Baking", "Tandoor Cooking", "Vegetarian cooking", "Non-Vegetarian cooking", ]
  };


  $(document).ready(function () {
  const jobTypeDropdown = $('#jobType');
  const skillsInput = $('#skills');

  Object.keys(jobTypeSkills).forEach(type => {
    jobTypeDropdown.append(new Option(type, type));
  });

  
  jobTypeDropdown.on('change', function () {
    const selectedType = $(this).val();
    const skills = jobTypeSkills[selectedType] || [];
    skillsInput.val(skills.join(', '));
  });
});
</script>

<?php include 'footer.php'; ?>
</body>
</html>


