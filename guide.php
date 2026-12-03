<?php
// Public guide: explains what BidBoard is and how each role uses it

session_name("bidboard_client");
session_start();

$page_title = "How BidBoard Works";
$nav_context = isset($_SESSION["client_id"]) ? "client" : "public";
require_once "includes/header.php";
?>

<div class="page-wrap">
    <div class="container" style="max-width:860px;">

        <div class="page-header">
            <h1>How BidBoard works</h1>
            <p>A one-minute guide for new visitors.</p>
        </div>

        <div class="card" style="margin-bottom:1.25rem;">
            <div class="card-body">
                <p>
                    BidBoard is a freelance task marketplace. <strong>Clients</strong> post work they need
                    done and set a budget. <strong>Freelancers</strong> compete by sending a price and a
                    short pitch. The client compares the bids and picks the best one.
                </p>
            </div>
        </div>

        <div class="task-grid" style="margin-bottom:1.25rem;">

            <div class="card">
                <div class="card-header">I need work done (Client)</div>
                <div class="card-body">
                    <ol style="padding-left:1.2rem; line-height:1.9;">
                        <li>Create a client account and log in.</li>
                        <li>Post a task with a description, budget (Rs.) and deadline.</li>
                        <li>Open your task to see the bids that arrive.</li>
                        <li>Accept one bid. The others are rejected automatically and the task moves to <em>In Progress</em>.</li>
                        <li>When the work is finished, mark the task <em>Completed</em>.</li>
                    </ol>
                    <p class="text-sm text-muted">You can edit or delete a task while it is still open.</p>
                    <a href="/bidboard/auth/client_register.php" class="btn btn-primary btn-sm" style="margin-top:0.75rem;">Create a client account</a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">I want to find work (Freelancer)</div>
                <div class="card-body">
                    <ol style="padding-left:1.2rem; line-height:1.9;">
                        <li>Browse open tasks. Use search and the category filter.</li>
                        <li>Open a task and read the details.</li>
                        <li>Send a bid with your name, email, price and a short pitch. No account is needed.</li>
                        <li>Check the result any time under <em>My Bids</em> using your email.</li>
                    </ol>
                    <p class="text-sm text-muted">You may also get an email when your bid is accepted or rejected.</p>
                    <a href="/bidboard/index.php" class="btn btn-primary btn-sm" style="margin-top:0.75rem;">Browse open tasks</a>
                </div>
            </div>

        </div>

        <div class="card">
            <div class="card-header">Good to know</div>
            <div class="card-body">
                <ul style="padding-left:1.2rem; line-height:1.9;">
                    <li>All amounts are in <strong>Rs.</strong> (Nepalese Rupees).</li>
                    <li>You can bid <strong>once per task</strong> with the same email.</li>
                    <li>Only <strong>open</strong> tasks accept bids.</li>
                    <li>Something suspicious? Use the <strong>Report</strong> option on a task. Clients can also report bids.</li>
                    <li>Use a real email address. It is checked for validity before it is accepted.</li>
                </ul>
            </div>
        </div>

    </div>
</div>

<script>
// Remember that the guide was read, so the homepage banner stops showing
try { localStorage.setItem("bidboard_guide_seen", "1"); } catch (e) {}
</script>

<?php require_once "includes/footer.php"; ?>
