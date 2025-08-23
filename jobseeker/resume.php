<?php
session_start();
include '../header.php';
include 'sidebar.php';
include '../db.php';
?>
<link rel="stylesheet" href="jobseeker.css">
<link rel="stylesheet" href="responsive.css">


<div class="content">
    <h2 class="page-title">My Resume</h2>

    <form action="resume.php" method="POST" enctype="multipart/form-data" class="resume-form">
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" >
        </div>

        <div class="form-group">
            <label for="email">E-Mail</label>
            <input type="email" id="email" name="email" >
        </div>

        <div class="form-group">
            <label for="education">Education</label>
            <textarea id="education" name="education" ></textarea>
        </div>

        <div class="form-group">
            <label for="experience">Work Experience</label>
            <textarea id="experience" name="experience" ></textarea>
        </div>

        <div class="form-group">
            <label for="skills">Skills</label>
            <input type="text" id="skills" name="skills" placeholder="Enter your skills">
        </div>

        <div class="form-group">
            <label for="projects">Project Details</label>
            <textarea id="projects" name="projects" placeholder="Enter your project details"></textarea>
        </div>

        <div class="form-group">
            <label for="resume_doc">Upload Resume Document</label>
            <input type="file" id="resume_doc" name="resume_doc">
        </div>

        <div class="form-actions">
            <button type="button" class="btn edit-btn">Edit</button>
            <button type="submit" class="btn save-btn">Save</button>
        </div>
    </form>
</div>

<?php include '../footer.php'; ?>
