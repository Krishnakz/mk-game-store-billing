<?php
session_start();
if(!isset($_SESSION['access'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

$msg = "";
$msgType = "";

$order_id = "MK" . time() . rand(100, 999);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer = $_POST['customer'];
    $game     = $_POST['game'];
    $amount   = $_POST['amount'];
    $status   = $_POST['status'];
    $date     = $_POST['date'];

    $stmt1 = $conn->prepare("INSERT INTO customersdate (order_id, customer_name, game_name, amount, status, date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt2 = $conn->prepare("INSERT INTO orders (order_id, customer_name, game_name, amount, status, date) VALUES (?, ?, ?, ?, ?, ?)");

    if ($stmt1 && $stmt2) {

        $stmt1->bind_param("ssssss", $order_id, $customer, $game, $amount, $status, $date);
        $stmt2->bind_param("ssssss", $order_id, $customer, $game, $amount, $status, $date);

        $run1 = $stmt1->execute();
        $run2 = $stmt2->execute();

        if ($run1 && $run2) {
            $msg = "Data Saved in Both Tables Successfully ✅";
            $msgType = "success";
            $order_id = "GK" . time() . rand(100, 999);
        } else {
            $msg = "Error Saving Data ❌";
            $msgType = "danger";
        }

        $stmt1->close();
        $stmt2->close();

    } else {
        $msg = "Prepare Failed: " . $conn->error;
        $msgType = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GameKadai.shop - Customer Entry</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
body {
    background: linear-gradient(135deg, #070b1a, #0d1329, #170b2e);
    color: #fff;
    font-family: Arial, sans-serif;
    overflow-x: hidden;
}

.sidebar {
    min-height: 100vh;
    background: rgba(10, 15, 30, 0.95);
    border-right: 1px solid rgba(0, 255, 255, 0.15);
    box-shadow: 0 0 20px rgba(0, 255, 255, 0.08);
}

.brand-title {
    color: #00f7ff;
    font-size: 28px;
    font-weight: bold;
    text-shadow: 0 0 10px #00f7ff;
    letter-spacing: 1px;
}

.brand-sub {
    color: #ff00ea;
    font-size: 13px;
    letter-spacing: 2px;
}

.sidebar .nav-link {
    color: #cbd5e1;
    border-radius: 12px;
    margin-bottom: 8px;
    padding: 12px 14px;
    transition: 0.3s;
    font-size: 15px;
}

.sidebar .nav-link i {
    margin-right: 10px;
}

.sidebar .nav-link:hover,
.sidebar .nav-link.active {
    color: #fff;
    background: linear-gradient(90deg, rgba(0,247,255,0.18), rgba(255,0,234,0.16));
    box-shadow: 0 0 10px rgba(0,247,255,0.18);
}

.card-box {
    background: rgba(15, 23, 42, 0.95);
    border-radius: 15px;
    border: 1px solid #00f7ff33;
    box-shadow: 0 0 15px rgba(0,247,255,0.08);
}

.title {
    text-align: center;
    font-size: 32px;
    color: #00f7ff;
    text-shadow: 0 0 10px #00f7ff;
    font-weight: bold;
}

.sub-title {
    text-align: center;
    color: #ff00ea;
    letter-spacing: 2px;
    font-size: 13px;
    margin-bottom: 25px;
}

.form-label {
    color: aqua;
}

.form-control, .form-select {
    background: #0f172a;
    color: white;
    border: 1px solid #00f7ff44;
}

.form-control:focus, .form-select:focus {
    background: #0f172a;
    color: white;
    border-color: #00f7ff;
    box-shadow: none;
}

.btn-custom {
    background: linear-gradient(90deg,#00f7ff,#ff00ea);
    color: white;
    border: none;
    font-weight: bold;
    padding: 12px;
    border-radius: 10px;
}

.btn-custom:hover {
    opacity: 0.9;
    color: white;
}
</style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <div class="col-lg-2 sidebar p-3">
            <div class="text-center my-3">
                <div class="brand-title">🎮GameKadai.shop</div>
                <div class="brand-sub">STORE PANEL</div>
            </div>

          <nav class="nav flex-column mt-4">
                <a class="nav-link" href="dashboard.php"><i class="bi bi-speedometer2"></i>Dashboard</a>
                <a class="nav-link" href="index.php"><i class="bi bi-controller"></i>Daily Entry</a>
                <a class="nav-link" href="display.php"><i class="bi bi-bag-check"></i>Display Database</a>
                <a class="nav-link active" href="customer.php"><i class="bi bi-people"></i>Customers Entry</a>
                <a class="nav-link" href="customerdate.php"><i class="bi bi-database"></i>Customers Data</a>
                <a class="nav-link" href="invoice.php"><i class="bi bi-receipt"></i>Invoice System</a>
                <a class="nav-link" href="#" onclick="logout()"><i class="bi bi-box-arrow-right"></i>Logout</a>
            </nav>
        </div>

        <div class="col-lg-10">
            <div class="container mt-5">
                <div class="row justify-content-center">
                    <div class="col-md-6">

                        <div class="card-box p-4">
                            <div class="title">MK GAMES STORE</div>
                            <div class="sub-title">CUSTOMER ENTRY PANEL</div>
                            <h4 class="text-center mb-4">Customer Entry</h4>

                            <?php if ($msg != "") { ?>
                                <div class="alert alert-<?php echo $msgType; ?>">
                                    <?php echo $msg; ?>
                                </div>
                            <?php } ?>

                            <form method="POST">

                                <div class="mb-3">
                                    <label class="form-label">Order ID</label>
                                    <input type="text" name="order" class="form-control" value="<?php echo $order_id; ?>" readonly>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Customer Name</label>
                                    <input type="text" name="customer" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Customer Number</label>
                                    <input type="number" name="number" class="form-control" required>
                                </div>

                                <div class="mb-3">
<label class="form-label">Game Name</label>
<select name="game" id="game" class="form-select" required onchange="setPrice()">
 

<option value="">Select Game</option>


<option data-price="179">Assassin Creed 2</option>
<option data-price="179">Assassin Creed 3</option>
<option data-price="299">Assassin Creed 4 (Black Flag)</option>
<option data-price="179">Assassin Creed Brotherhood</option>
<option data-price="499">Assassin Creed Bundle</option>
<option data-price="179">Assassin Creed Mirage</option>
<option data-price="189">Assassin Creed Revelations</option>
<option data-price="189">Assassin Creed Rogue</option>
<option data-price="199">Assassin Creed Shadows</option>
<option data-price="199">Assassin Creed Unity</option>
<option data-price="199">Assassin Creed Valhalla</option>
<option data-price="199">ARK Ascended</option>
<option data-price="199">ARK Survival Evolved</option>
<option data-price="199">Assetto Corsa</option>
<option data-price="299">Avatar Frontiers of Pandora</option>


<option data-price="199">Batman</option>
<option data-price="399">Batman Bundle</option>
<option data-price="199">Beam NG Drive</option>
<option data-price="199">Black Myth Wukong</option>
<option data-price="249">Borderlands Series</option>


<option data-price="199">Car Dealership Simulator</option>
<option data-price="199">Car Dealer Simulator</option>
<option data-price="199">Car For Sale Simulator 2023</option>
<option data-price="199">Car X Drift</option>
<option data-price="24">Cities Skyline 2</option>
<option data-price="299">Code Vein 2</option>
<option data-price="299">Cricket 19</option>
<option data-price="349">Cricket 24 Offline</option>
<option data-price="389">Cricket 26 Online</option>
<option data-price="199">Cyberpunk</option>


<option data-price="189">Days Gone</option>
<option data-price="189">Dead Space Remake</option>
<option data-price="199">Demon Slayer</option>
<option data-price="249">Demon Slayer 2</option>
<option data-price="199">Detroit Become Human</option>
<option data-price="219">Devil May Cry 5</option>
<option data-price="199">Disney Pixel Cars</option>
<option data-price="199">Doom Dark Ages</option>
<option data-price="199">Dragon Ball Fighter Z</option>
<option data-price="299">Dragon Ball Kakarot Z</option>
<option data-price="199">Dragon Ball Xenoverse</option>
<option data-price="229">Dragon Dogma 2</option>
<option data-price="199">Dying Light 1/2</option>
<option data-price="249">Dying Light Beast Deluxe Edition</option>


<option data-price="199">Elden Ring</option>
<option data-price="219">Elden Ring Nightreign</option>
<option data-price="199">Euro Truck Simulator 2</option>


<option data-price="179">Far Cry</option>
<option data-price="189">Far Cry 2</option>
<option data-price="189">Far Cry 3</option>
<option data-price="189">Far Cry 4</option>
<option data-price="189">Far Cry 5</option>
<option data-price="199">Far Cry 6</option>
<option data-price="199">Far Cry New Dawn</option>
<option data-price="219">Far Cry Primal</option>
<option data-price="389">Far Cry Bundle</option>
<option data-price="299">F1 25 Iconic Edition</option>
<option data-price="199">FC 25</option>
<option data-price="150">FC 26 Football Game</option>
<option data-price="75">Forza Horizon 4</option>
<option data-price="99">Forza Horizon 5</option>
<option data-price="200">Forza Horizon 6 Offline</option>


<option data-price="99">Gas Station Simulator</option>
<option data-price="99">Ghost of Tsushima</option>
<option data-price="99">God of War</option>
<option data-price="99">God of War Ragnarok</option>
<option data-price="75">GTA 3</option>
<option data-price="75">GTA 4</option>
<option data-price="100">GTA 5</option>
<option data-price="75">GTA San Andreas</option>
<option data-price="75">GTA Vice City</option>
<option data-price="180">GTA Trilogy</option>


<option data-price="100">Hell Is Us</option>
<option data-price="99">High On Life Part 2</option>
<option data-price="99">Hitman Absolution</option>
<option data-price="99">Hitman 3 Deluxe</option>
<option data-price="99">Hogwarts Legacy</option>
<option data-price="99">Hollow Knight</option>
<option data-price="150">Hollow Knight Silksong</option>


<option data-price="150">Inzoi</option>
<option data-price="99">Indiana Jones</option>


<option data-price="150">Jurassic World Evolution 3</option>


<option data-price="150">Khazan</option>

<option data-price="99">Last of Us</option>
<option data-price="150">Last of Us Part 2</option>
<option data-price="99">Lego Marvel Avengers</option>
<option data-price="180">Lost Soul Aside</option>

<option data-price="99">Mafia Collection</option>
<option data-price="180">Mafia Old Country</option>
<option data-price="100">MGS Snake Eater</option>
<option data-price="99">Mindsey 3</option>
<option data-price="150">Mortal Kombat 1</option>
<option data-price="150">Mortal Kombat 11</option>
<option data-price="99">My Summer Car</option>

<option data-price="150">Naruto Bundle</option>
<option data-price="150">NFS Heat</option>
<option data-price="100">NFS Hot Pursuit</option>
<option data-price="150">NFS Most Wanted</option>
<option data-price="150">NFS Payback</option>
<option data-price="150">NFS Unbound</option>
<option data-price="180">Nioh 2 + Nioh 3</option>

<option data-price="99">Palworld</option>
<option data-price="99">Persona 3</option>
<option data-price="99">Persona 4 Golden</option>
<option data-price="99">Persona 5 Royal</option>
<option data-price="99">Persona 5 Strikers</option>
<option data-price="99">Phasmophobia</option>
<option data-price="150">Poppy Playtime All Chapters</option>
<option data-price="150">Poppy Playtime Full (1–4)</option>
<option data-price="180">Pragmata Deluxe Edition</option>
<option data-price="180">Prince of Persia Bundle</option>

<option data-price="99">Quarantine Zone</option>

<option data-price="100">RDR 2</option>
<option data-price="99">Ready Or Not</option>
<option data-price="500">Resident Evil 1 to 9 Bundle</option>
<option data-price="350">Resident Evil 1 to 8 Bundle</option>
<option data-price="99">Resident Evil 2</option>
<option data-price="99">Resident Evil 3</option>
<option data-price="99">Resident Evil 4</option>
<option data-price="99">Resident Evil 5</option>
<option data-price="99">Resident Evil 6</option>
<option data-price="99">Resident Evil 7</option>
<option data-price="99">Resident Evil 8</option>
<option data-price="180">Resident Evil 9</option>
<option data-price="99">Riders Republic</option>

<option data-price="99">Schedule 1</option>
<option data-price="99">Schedule 2</option>
<option data-price="99">Sekiro</option>
<option data-price="100">Silent Hill F Deluxe</option>
<option data-price="99">Spiderman Miles Morales</option>
<option data-price="99">Spiderman Remastered</option>
<option data-price="150">Spiderman 2 Deluxe Edition</option>
<option data-price="180">Split Fiction</option>
<option data-price="100">Space Marine 2</option>
<option data-price="99">Star Wars Battlefront 2</option>
<option data-price="99">Star Wars Knights Republic 2</option>
<option data-price="100">Stellar Blade</option>
<option data-price="99">Street Fighter 4</option>
<option data-price="150">Street Fighter 5</option>
<option data-price="160">Street Fighter 6</option>

<option data-price="99">Tekken 7</option>
<option data-price="150">Tekken 8</option>
<option data-price="99">The Witcher 3</option>
<option data-price="200">TopSpin 2K25</option>
<option data-price="99">Tomb Raider</option>

<option data-price="99">Uncharted</option>


<option data-price="120">Victoria 3 Starter Edition</option>


<option data-price="100">Wuchang Fallen Feather</option>
<option data-price="80">WWE 2K20</option>
<option data-price="99">WWE 2K22</option>
<option data-price="99">WWE 2K23</option>
<option data-price="150">WWE 2K25</option>
<option data-price="180">WWE 2K26 & 2K25 Combo</option>


<option value="">Select Online Game</option>

<option data-price="350">ARC Raiders Online</option>
<option data-price="250">ARC Raiders Online Activation</option>

<option data-price="200">Cricket 24 Online</option>
<option data-price="250">Cricket 26 Online</option>

<option data-price="200">Forza Horizon 5 Online</option>
<option data-price="350">Forza Horizon 5 Premium Edition Online</option>
<option data-price="300">Forza Horizon 6 Online</option>
<option data-price="350">Forza Horizon 6 Premium Edition Online</option>

<option data-price="1299">GTA Online</option>

<option data-price="150">Meccha Chameleon Online</option>

<option data-price="1399">RDR2 Online</option>

<option data-price="200">Sea of Thieves Online</option>



</select>
</div>
                      

                                <div class="mb-3">
                                    <label class="form-label">Amount</label>
                                    <input type="number" name="amount" id="amount" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select" required>
                                        <option value="">Select</option>
                                        <option>Completed</option>
                                        <option>Pending</option>
                                        <option>Processing</option>
                                        <option>Cancelled</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Date</label>
                                    <input type="date" name="date" class="form-control" required>
                                </div>

                                <button type="submit" class="btn btn-custom w-100">Submit</button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function setPrice() {
    var game = document.getElementById("game");
    var selectedOption = game.options[game.selectedIndex];
    var price = selectedOption.getAttribute("data-price");

    if (price) {
        document.getElementById("amount").value = price;
    } else {
        document.getElementById("amount").value = "";
    }
}

function logout() {
    if(confirm('Are you sure you want to logout?')) {
        window.location.href = 'logout.php';
    }
}
</script>

</body>
</html>