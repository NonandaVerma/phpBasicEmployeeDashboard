<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Workspace Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <?php
    // =====================================================
    // EMPLOYEE DATA
    // =====================================================
    $employee1 = [
        "name" => "Rahul Sharma",
        "department" => "Developer",
        "experience" => 4,
        "salary" => 55000,
        "performance" => 92,
        "workMode" => "Hybrid",
        "active" => true
    ];

    $employee2 = [
        "name" => "Priya Mehta",
        "department" => "HR",
        "experience" => 2,
        "salary" => 38000,
        "performance" => 74,
        "workMode" => "WFH",
        "active" => true
    ];

    $employee3 = [
        "name" => "Arjun Verma",
        "department" => "Designer",
        "experience" => 1,
        "salary" => 28000,
        "performance" => 55,
        "workMode" => "Office",
        "active" => false
    ];

    $employee4 = [
        "name" => "Neha Kapoor",
        "department" => "Team Lead",
        "experience" => 7,
        "salary" => 92000,
        "performance" => 96,
        "workMode" => "Office",
        "active" => true
    ];

    $employee5 = [
        "name" => "Karan Singh",
        "department" => "Intern",
        "experience" => 1,
        "salary" => 18000,
        "performance" => 65,
        "workMode" => "WFH",
        "active" => true
    ];

    // =====================================================
    // RAHUL LOGIC
    // =====================================================
    $rahulBonus = 6000;
    $rahulTax = 3000;
    $rahulNetSalary = $employee1["salary"] + $rahulBonus - $rahulTax;

    // IF ELSE
    if ($employee1["performance"] >= 90) {
        $rahulPerformance = "Excellent";
    } elseif ($employee1["performance"] >= 70) {
        $rahulPerformance = "Good";
    } else {
        $rahulPerformance = "Needs Improvement";
    }

    // NESTED IF ELSE
    if ($employee1["active"]) {
        if ($employee1["experience"] >= 4) {
            $rahulAccess = "Full Admin Access Granted";
        } else {
            $rahulAccess = "Limited Dashboard Access";
        }
    } else {
        $rahulAccess = "Account Disabled";
    }

    // SWITCH CASE
    switch ($employee1["department"]) {
        case "Developer":
            $rahulWorkspace = "Developer Workspace";
            break;
        case "HR":
            $rahulWorkspace = "HR Workspace";
            break;
        default:
            $rahulWorkspace = "General Workspace";
    }

    // MATCH EXPRESSION
    $rahulLevel = match (true) {
        $employee1["experience"] >= 6 => "Senior Employee",
        $employee1["experience"] >= 3 => "Mid Level Employee",
        default => "Junior Employee"
    };

    // LOGICAL OPERATOR
    if ($employee1["performance"] >= 90 && $employee1["active"]) {
        $rahulReward = "Eligible For Performance Bonus";
    } else {
        $rahulReward = "No Bonus";
    }

    // TERNARY
    $rahulStatus = $employee1["active"] ? "Active" : "Inactive";


    // =====================================================
    // PRIYA LOGIC
    // =====================================================
    $priyaStatus = $employee2["active"] ? "Active" : "Inactive";

    switch ($employee2["department"]) {
        case "HR":
            $priyaWorkspace = "HR Management Panel";
            break;
        default:
            $priyaWorkspace = "General Workspace";
    }


    // =====================================================
    // ARJUN LOGIC
    // =====================================================
    $arjunStatus = $employee3["active"] ? "Active" : "Inactive";

    if (!$employee3["active"]) {
        $arjunAccess = "Training Access Only";
    }


    // =====================================================
    // NEHA LOGIC
    // =====================================================
    $leadBonus = 12000;
    $leadTax = 6000;
    $leadNetSalary = $employee4["salary"] + $leadBonus - $leadTax;

    $nehaLevel = match (true) {
        $employee4["experience"] >= 6 => "Leadership Team",
        default => "Employee"
    };


    // =====================================================
    // KARAN LOGIC
    // =====================================================
    if ($employee5["department"] == "Intern" || $employee5["experience"] <= 1) {
        $karanAccess = "Training Dashboard Access";
    }
    ?>

    <nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm py-3">
        <div class="container">
            <span class="navbar-brand fw-bold fs-4 text-primary">
                Employee Workspace Portal
            </span>
            <span class="badge bg-success px-3 py-2">
                Session Active
            </span>
        </div>
    </nav>

    <main class="container py-5">
        <div class="row g-4">

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4">Search Employee</h4>
                        <label class="form-label">Employee Username</label>
                        <input type="text" class="form-control mb-4" id="employeeSearch" placeholder="Enter username">

                        <div class="employee-list mb-4">
                            <div class="employee-item">
                                <div>
                                    <h6 class="mb-1"><?php echo $employee1["name"]; ?></h6>
                                    <small class="text-muted"><?php echo $employee1["department"]; ?></small>
                                </div>
                                <span class="badge bg-primary"><?php echo $rahulStatus; ?></span>
                            </div>

                            <div class="employee-item">
                                <div>
                                    <h6 class="mb-1"><?php echo $employee2["name"]; ?></h6>
                                    <small class="text-muted"><?php echo $employee2["department"]; ?></small>
                                </div>
                                <span class="badge bg-warning text-dark"><?php echo $priyaStatus; ?></span>
                            </div>

                            <div class="employee-item">
                                <div>
                                    <h6 class="mb-1"><?php echo $employee3["name"]; ?></h6>
                                    <small class="text-muted"><?php echo $employee3["department"]; ?></small>
                                </div>
                                <span class="badge bg-danger"><?php echo $arjunStatus; ?></span>
                            </div>

                            <div class="employee-item">
                                <div>
                                    <h6 class="mb-1"><?php echo $employee4["name"]; ?></h6>
                                    <small class="text-muted"><?php echo $employee4["department"]; ?></small>
                                </div>
                                <span class="badge bg-dark">Leadership</span>
                            </div>

                            <div class="employee-item">
                                <div>
                                    <h6 class="mb-1"><?php echo $employee5["name"]; ?></h6>
                                    <small class="text-muted"><?php echo $employee5["department"]; ?></small>
                                </div>
                                <span class="badge bg-info">Intern</span>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button class="btn btn-primary" id="viewBtn">View Employee Details</button>
                            <button class="btn btn-light border" id="clearBtn">Clear Panel</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">

                <div class="card border-0 shadow-sm text-center p-5" id="placeholderCard">
                    <div class="card-body">
                        <div class="display-5 mb-3">👨‍💼</div>
                        <h4 class="fw-bold mb-2">Search an employee</h4>
                        <p class="text-muted mb-0">
                            Enter an employee username to view workspace details and payroll information.
                        </p>
                    </div>
                </div>

                <div class="employee-card d-none" id="rahulCard">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="https://i.pravatar.cc/120?img=12" class="profile-img">
                                    <div>
                                        <h3 class="fw-bold mb-1"><?php echo $employee1["name"]; ?></h3>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <span class="badge bg-primary"><?php echo $employee1["department"]; ?></span>
                                            <span class="badge bg-success"><?php echo $employee1["workMode"]; ?></span>
                                        </div>
                                    </div>
                                </div>
                                <span class="badge bg-success p-2">Full Access</span>
                            </div>

                            <p class="text-muted mt-3 mb-0"><strong>Workspace:</strong> <?php echo $rahulWorkspace; ?></p>

                            <div class="row g-3 mt-2">
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <small class="text-muted">Experience</small>
                                        <h5 class="fw-bold mt-1"><?php echo $employee1["experience"]; ?> Years</h5>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <small class="text-muted">Performance</small>
                                        <h5 class="fw-bold mt-1"><?php echo $rahulPerformance; ?> (<?php echo $employee1["performance"]; ?>%)</h5>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <small class="text-muted">Employee Level</small>
                                        <h6 class="fw-bold mt-2"><?php echo $rahulLevel; ?></h6>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-success mt-4">
                                <?php echo $rahulAccess; ?>
                            </div>

                            <div class="payroll-card mt-4">
                                <h5 class="fw-bold mb-4">Payroll Details</h5>
                                <div class="salary-row">
                                    <span>Base Salary</span>
                                    <strong>₹<?php echo $employee1["salary"]; ?></strong>
                                </div>
                                <div class="salary-row">
                                    <span>Bonus</span>
                                    <strong>₹<?php echo $rahulBonus; ?></strong>
                                </div>
                                <div class="salary-row">
                                    <span>Tax</span>
                                    <strong>₹<?php echo $rahulTax; ?></strong>
                                </div>
                                <div class="salary-row border-0">
                                    <span>Net Salary</span>
                                    <strong class="text-primary">₹<?php echo $rahulNetSalary; ?></strong>
                                </div>
                            </div>

                            <div class="alert alert-primary mt-4">
                                <?php echo $rahulReward; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="employee-card d-none" id="priyaCard">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="https://i.pravatar.cc/120?img=47" class="profile-img">
                                    <div>
                                        <h3 class="fw-bold mb-1"><?php echo $employee2["name"]; ?></h3>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <span class="badge bg-warning text-dark"><?php echo $employee2["department"]; ?></span>
                                            <span class="badge bg-secondary"><?php echo $employee2["workMode"]; ?></span>
                                        </div>
                                    </div>
                                </div>
                                <span class="badge bg-warning text-dark p-2">HR Access</span>
                            </div>

                            <p class="text-muted mt-3 mb-0"><strong>Panel Target:</strong> <?php echo $priyaWorkspace; ?></p>

                            <div class="row g-3 mt-2">
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <small class="text-muted">Experience</small>
                                        <h5 class="fw-bold mt-1"><?php echo $employee2["experience"]; ?> Years</h5>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <small class="text-muted">Performance Score</small>
                                        <h5 class="fw-bold mt-1"><?php echo $employee2["performance"]; ?>%</h5>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <small class="text-muted">Base Salary</small>
                                        <h5 class="fw-bold mt-1">₹<?php echo $employee2["salary"]; ?></h5>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-warning mt-4">
                                Limited HR Dashboard Access
                            </div>
                        </div>
                    </div>
                </div>

                <div class="employee-card d-none" id="arjunCard">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="https://i.pravatar.cc/120?img=53" class="profile-img">
                                    <div>
                                        <h3 class="fw-bold mb-1"><?php echo $employee3["name"]; ?></h3>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <span class="badge bg-danger"><?php echo $employee3["department"]; ?></span>
                                            <span class="badge bg-dark"><?php echo $employee3["workMode"]; ?></span>
                                        </div>
                                    </div>
                                </div>
                                <span class="badge bg-danger p-2">Restricted</span>
                            </div>

                            <div class="row g-3 mt-4">
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <small class="text-muted">Experience</small>
                                        <h5 class="fw-bold mt-1"><?php echo $employee3["experience"]; ?> Year</h5>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <small class="text-muted">Performance</small>
                                        <h5 class="fw-bold mt-1"><?php echo $employee3["performance"]; ?>%</h5>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <small class="text-muted">Account Status</small>
                                        <h5 class="fw-bold mt-1 text-danger">Inactive</h5>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-danger mt-4">
                                <?php echo $arjunAccess; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="employee-card d-none" id="nehaCard">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="https://i.pravatar.cc/120?img=32" class="profile-img">
                                    <div>
                                        <h3 class="fw-bold mb-1"><?php echo $employee4["name"]; ?></h3>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <span class="badge bg-dark"><?php echo $employee4["department"]; ?></span>
                                            <span class="badge bg-success"><?php echo $employee4["workMode"]; ?></span>
                                        </div>
                                    </div>
                                </div>
                                <span class="badge bg-success p-2">Leadership Access</span>
                            </div>

                            <div class="row g-3 mt-4">
                                <div class="col-md-3">
                                    <div class="info-box">
                                        <small class="text-muted">Experience</small>
                                        <h5 class="fw-bold mt-1"><?php echo $employee4["experience"]; ?> Years</h5>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="info-box">
                                        <small class="text-muted">Performance</small>
                                        <h5 class="fw-bold mt-1"><?php echo $employee4["performance"]; ?>%</h5>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="info-box">
                                        <small class="text-muted">Category</small>
                                        <h6 class="fw-bold mt-2 text-wrap"><?php echo $nehaLevel; ?></h6>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="info-box">
                                        <small class="text-muted">Team Status</small>
                                        <h5 class="fw-bold mt-1">Active</h5>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-success mt-4">
                                Full Leadership Dashboard Access Granted
                            </div>

                            <div class="payroll-card mt-4">
                                <h5 class="fw-bold mb-4">Executive Payroll</h5>
                                <div class="salary-row">
                                    <span>Base Salary</span>
                                    <strong>₹<?php echo $employee4["salary"]; ?></strong>
                                </div>
                                <div class="salary-row">
                                    <span>Leadership Bonus</span>
                                    <strong>₹<?php echo $leadBonus; ?></strong>
                                </div>
                                <div class="salary-row">
                                    <span>Tax</span>
                                    <strong>₹<?php echo $leadTax; ?></strong>
                                </div>
                                <div class="salary-row border-0">
                                    <span>Net Salary</span>
                                    <strong class="text-success">₹<?php echo $leadNetSalary; ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="employee-card d-none" id="karanCard">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="https://i.pravatar.cc/120?img=15" class="profile-img">
                                    <div>
                                        <h3 class="fw-bold mb-1"><?php echo $employee5["name"]; ?></h3>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <span class="badge bg-info text-dark"><?php echo $employee5["department"]; ?></span>
                                            <span class="badge bg-dark"><?php echo $employee5["workMode"]; ?></span>
                                        </div>
                                    </div>
                                </div>
                                <span class="badge bg-warning text-dark p-2">Training Access</span>
                            </div>

                            <div class="row g-3 mt-4">
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <small class="text-muted">Duration</small>
                                        <h5 class="fw-bold mt-1"><?php echo $employee5["experience"]; ?> Year</h5>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <small class="text-muted">Progress Score</small>
                                        <h5 class="fw-bold mt-1"><?php echo $employee5["performance"]; ?>%</h5>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <small class="text-muted">Stipend Base</small>
                                        <h5 class="fw-bold mt-1">₹<?php echo $employee5["salary"]; ?></h5>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-warning mt-4">
                                <?php echo $karanAccess; ?>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>

</html>