<?php

function isAdmin()
{

    return $_SESSION['role'] == 'admin';
}

function isOperator()
{

    return $_SESSION['role'] == 'operator';
}

function isViewer()
{

    return $_SESSION['role'] == 'viewer';
}
