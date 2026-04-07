<?php
include "conn.php";
session_start();
if(isset($_SESSION['admin_id'])) 
{
    include "header.php";
$query="SELECT * FROM infopodcast ORDER BY id DESC;";
$result=mysqli_query($conn,$query);

?>

<!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">

              <!-- Table with stripped rows -->
              <table class="table datatable" style="width:50%; margin-left:300px">
                <thead>
                  <tr>
                    <th>Serial No</th>
                    <th>Name</th>
                    <th>Country</th>
                    <th>Email</th>
                    <th>Phone/Whatsapp Number</th>
                    <th>Website/Socials Link</th>
                    <th>Expertise</th>
                    <th>Career</th>
                    <th scope="col">ACTION</th>

                  </tr>
                </thead>
                <tbody>
                <?php 
                $i=1;
                while($row=mysqli_fetch_array($result))
        {
        echo "<tr>";
        echo"<td>".$i++."</td>";
        echo"<td>".$row['name']."</td>";
        echo"<td>".$row['country']."</td>";
        echo"<td>".$row['email']."</td>";
        echo"<td>".$row['phone']."</td>";
        echo"<td>".$row['socials']."</td>";
        echo"<td>".$row['expertise']."</td>";
        echo"<td>".$row['career']."</td>";
        echo "<td><a href='deletebooking.php?id=".$row['id']."'>Delete</a> </td>";

        echo "</tr>";
        }
        ?>
                </tbody>
              </table>
              <!-- End Table with stripped rows -->

            </div>
          </div>

        </div>
      </div>
    </section>

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <?php
include "footer.php";
}else{
  ?>
  <a href="index.php">
    <button onclick="createRipple(event)" style="
        position: relative;
        padding: 15px 40px;
        font-size: 18px;
        color: #fff;
        text-transform: uppercase;
        letter-spacing: 2px;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        background: linear-gradient(45deg, #0ff, #f0f, #0ff);
        background-size: 200%;
        box-shadow: 
            0 0 10px #0ff,
            0 0 20px #f0f,
            0 0 40px #0ff;
        transition: 0.3s;
        animation: glowMove 3s linear infinite;
        overflow: hidden;
    ">
        Login First
    </button>
</a>

<style>
button:hover {
    transform: scale(1.1) rotateX(15deg);
    box-shadow: 
        0 0 20px #0ff,
        0 0 40px #f0f,
        0 0 80px #0ff;
}

button:active {
    transform: scale(0.95);
}

@keyframes glowMove {
    0% { background-position: 0%; }
    100% { background-position: 200%; }
}

button::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 12px;
    box-shadow: 0 0 20px #0ff, 0 0 40px #f0f;
    opacity: 0.6;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { opacity: 0.4; }
    50% { opacity: 1; }
    100% { opacity: 0.4; }
}

button span {
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,0.6);
    transform: scale(0);
    animation: ripple 0.6s linear;
}

@keyframes ripple {
    to {
        transform: scale(4);
        opacity: 0;
    }
}
</style>

<script>
function createRipple(event) {
    const button = event.currentTarget;

    const circle = document.createElement("span");
    const diameter = Math.max(button.clientWidth, button.clientHeight);
    const radius = diameter / 2;

    circle.style.width = circle.style.height = diameter + "px";
    circle.style.left = event.offsetX - radius + "px";
    circle.style.top = event.offsetY - radius + "px";

    const ripple = button.getElementsByTagName("span")[0];
    if (ripple) ripple.remove();

    button.appendChild(circle);
}
</script>

  <?php
}
?>

