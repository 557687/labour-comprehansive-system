<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">LCS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">👷 Labour</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="employer.php">🏢 Employer</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Admin login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>
                </ul>
                <form class="d-flex ms-lg-3" method="GET" action="search.php">
                    <input class="form-control me-2" type="search" name="job" placeholder="Search job" aria-label="Search job">
                    <button class="btn btn-light" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>
</header>

<style>
    body {
        padding-top: 70px; 
    }
    .navbar-brand {
        letter-spacing: 2px;
    }
    .navbar-nav .nav-link {
        font-size: 1.1rem;
        margin-right: 10px;
    }
    .navbar-nav .nav-link.active {
        font-weight: bold;
        color: #fff !important;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>