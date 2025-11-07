<?php
require_once 'db.php';
session_start();
function e($v){ return htmlspecialchars($v, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }

$reg = isset($_GET['reg']) ? trim($_GET['reg']) : '';
$token = isset($_GET['token']) ? trim($_GET['token']) : '';
if (!$reg || !$token) { http_response_code(400); echo "Invalid link."; exit; }

$stmt = $mysqli->prepare("SELECT * FROM registrations WHERE reg_id = ? AND edit_token = ? LIMIT 1");
$stmt->bind_param('ss', $reg, $token);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

if (!$row) { http_response_code(403); echo "Invalid or expired link."; exit; }
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
$csrf = $_SESSION['csrf_token'];
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Edit Registration</title><link rel="stylesheet" href="style.css"></head><body>
<main class="container">
  <h1>Edit Registration</h1>

  <form method="post" action="save_self.php">
    <input type="hidden" name="reg" value="<?php echo e($reg); ?>">
    <input type="hidden" name="token" value="<?php echo e($token); ?>">
    <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">

    <div class="field"><label for="fullname">Full name</label>
      <input id="fullname" name="fullname" type="text" value="<?php echo e($row['fullname']); ?>"></div>

    <div class="field"><label for="dob">Date of Birth</label>
      <input id="dob" name="dob" type="date" value="<?php echo e($row['dob']); ?>"></div>

    <div class="field"><label for="gender">Gender</label>
      <select id="gender" name="gender">
        <option value="">-- Select --</option>
        <option value="Male" <?php if($row['gender']=='Male') echo 'selected'; ?>>Male</option>
        <option value="Female" <?php if($row['gender']=='Female') echo 'selected'; ?>>Female</option>
        <option value="Other" <?php if($row['gender']=='Other') echo 'selected'; ?>>Other</option>
        <option value="Prefer not to say" <?php if($row['gender']=='Prefer not to say') echo 'selected'; ?>>Prefer not to say</option>
      </select></div>

    <div class="field"><label for="email">Email</label>
      <input id="email" name="email" type="email" value="<?php echo e($row['email']); ?>"></div>

    <div class="field"><label for="phone">Phone</label>
      <input id="phone" name="phone" type="tel" value="<?php echo e($row['phone']); ?>"></div>

    <div class="field"><label for="organisation">Organization</label>
      <input id="organisation" name="organisation" type="text" value="<?php echo e($row['organisation']); ?>"></div>

    <div class="field"><label for="jobtitle">Job Title</label>
      <input id="jobtitle" name="jobtitle" type="text" value="<?php echo e($row['jobtitle']); ?>"></div>

    <div class="field"><label for="city">City</label>
      <input id="city" name="city" type="text" value="<?php echo e($row['city']); ?>"></div>

    <div class="field"><label for="country">Country</label>
      <input id="country" name="country" type="text" value="<?php echo e($row['country']); ?>"></div>

    <div class="field"><label for="linkedin">LinkedIn</label>
      <input id="linkedin" name="linkedin" type="url" value="<?php echo e($row['linkedin']); ?>"></div>

    <div class="field"><label for="topic">Topic</label>
      <select id="topic" name="topic">
        <?php
        $topics = ['Introduction to AI','Advanced Web Development','Cloud Computing Basics','Cybersecurity for Beginners','Machine Learning Fundamentals','Data Science Essentials','Blockchain Technology','DevOps Practices','Mobile App Development'];
        foreach($topics as $t){
          $sel = ($row['topic']==$t) ? 'selected' : '';
          echo "<option value=\"".e($t)."\" $sel>".e($t)."</option>";
        }
        ?>
      </select></div>

    <div class="field"><label for="session">Preferred Session</label>
      <select id="session" name="session">
        <option value="Nov 15 - 10:00 AM" <?php if($row['session_time']=='Nov 15 - 10:00 AM') echo 'selected'; ?>>Nov 15 - 10:00 AM</option>
        <option value="Nov 15 - 6:00 PM" <?php if($row['session_time']=='Nov 15 - 6:00 PM') echo 'selected'; ?>>Nov 15 - 6:00 PM</option>
        <option value="Nov 16 - 9:00 AM" <?php if($row['session_time']=='Nov 16 - 9:00 AM') echo 'selected'; ?>>Nov 16 - 9:00 AM</option>
      </select></div>

    <div class="field"><label for="attendance">Attendance</label>
      <select id="attendance" name="attendance">
        <option value="Live" <?php if($row['attendance']=='Live') echo 'selected'; ?>>Live</option>
        <option value="Recording Only" <?php if($row['attendance']=='Recording Only') echo 'selected'; ?>>Recording Only</option>
      </select></div>

    <div class="field"><label for="language">Language</label>
      <select id="language" name="language">
        <option value="English" <?php if($row['language']=='English') echo 'selected'; ?>>English</option>
        <option value="Hindi" <?php if($row['language']=='Hindi') echo 'selected'; ?>>Hindi</option>
        <option value="Kannada" <?php if($row['language']=='Kannada') echo 'selected'; ?>>Kannada</option>
        <option value="Tamil" <?php if($row['language']=='Tamil') echo 'selected'; ?>>Tamil</option>
      </select></div>

    <div class="field"><label for="experience">Experience</label>
      <select id="experience" name="experience">
        <option value="Student" <?php if($row['experience']=='Student') echo 'selected'; ?>>Student</option>
        <option value="Beginner" <?php if($row['experience']=='Beginner') echo 'selected'; ?>>Beginner</option>
        <option value="Intermediate" <?php if($row['experience']=='Intermediate') echo 'selected'; ?>>Intermediate</option>
        <option value="Expert" <?php if($row['experience']=='Expert') echo 'selected'; ?>>Expert</option>
      </select></div>

    <div class="field"><label for="interests">Interests</label>
      <select id="interests" name="interests">
        <option value="AI" <?php if($row['interests']=='AI') echo 'selected'; ?>>Artificial Intelligence</option>
        <option value="Web Development" <?php if($row['interests']=='Web Development') echo 'selected'; ?>>Web Development</option>
        <option value="Cybersecurity" <?php if($row['interests']=='Cybersecurity') echo 'selected'; ?>>Cybersecurity</option>
        <option value="Cloud Computing" <?php if($row['interests']=='Cloud Computing') echo 'selected'; ?>>Cloud Computing</option>
        <option value="Data Science" <?php if($row['interests']=='Data Science') echo 'selected'; ?>>Data Science</option>
        <option value="UI/UX Design" <?php if($row['interests']=='UI/UX Design') echo 'selected'; ?>>UI/UX Design</option>
      </select></div>

    <div class="field"><label for="referral">How did you hear?</label>
      <select id="referral" name="referral">
        <option value="Social Media" <?php if($row['referral']=='Social Media') echo 'selected'; ?>>Social Media</option>
        <option value="Email" <?php if($row['referral']=='Email') echo 'selected'; ?>>Email</option>
        <option value="Friend" <?php if($row['referral']=='Friend') echo 'selected'; ?>>Friend</option>
        <option value="Advertisement" <?php if($row['referral']=='Advertisement') echo 'selected'; ?>>Advertisement</option>
      </select></div>

    <div class="field"><label for="questions">Questions / Comments</label>
      <textarea id="questions" name="questions"><?php echo e($row['questions']); ?></textarea></div>

    <div class="field checkbox">
      <label><input type="checkbox" name="recording" value="yes" <?php if($row['recording']) echo 'checked'; ?>> Send me recording</label>
      <label style="margin-left:12px"><input type="checkbox" name="newsletter" value="yes" <?php if($row['newsletter']) echo 'checked'; ?>> Subscribe to newsletter</label>
    </div>

    <div class="actions">
      <button type="submit">Save Changes</button>
      <a href="self.php?reg=<?php echo urlencode($reg); ?>&token=<?php echo urlencode($token); ?>"><button type="button" class="secondary">Cancel</button></a>
    </div>
  </form>
</main>
</body></html>
