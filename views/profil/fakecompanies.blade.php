@extends('layouts.oldtemplate')
@section('content')
    <div class="main-content">

        <?php
        echo '<table border="1" style="border-collapse:collapse;">';
        echo '<tr>';
        echo '<td>id</td>';
        echo '<td>membership</td>';
        echo '<td>Company name</td>';
        echo '<td>Company email</td>';
        echo '<td>cvr</td>';
        echo '<td>zip</td>';
        echo '<td>city</td>';
        echo '<td>phone</td>';
        echo '<td>payment settings</td>';
        echo '<td>expiry_date</td>';
        echo '</tr>';
        foreach($fakecompanies as $fakecompany){
        echo '<tr>';
        echo '<td>'.$fakecompany->id.'</td>';
        echo '<td>'.$fakecompany->member_ship.'</td>';
        echo '<td>'.$fakecompany->c_name.'</td>';
        echo '<td>'.$fakecompany->c_email.'</td>';
        echo '<td>'.$fakecompany->c_cvr.'</td>';
        echo '<td>'.$fakecompany->c_zip.'</td>';
        echo '<td>'.$fakecompany->c_city.'</td>';
        echo '<td>'.$fakecompany->c_phone.'</td>';
        echo '<td>'.$fakecompany->setting_payment.'</td>';
        echo '<td>'.$fakecompany->expairy_date.'</td>';
        ?>
        <td>
            <form action="{{route('delfakecompany',[$fakecompany->id])}}" method="POST">
                @method('DELETE')
                @csrf
                <button type="submit">Delete</button>
            </form>
        </td>
        <?php
        echo '</tr>';
        }
        ?>

    </div>
@endsection