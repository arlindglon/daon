<?php
session_start();

// সেশন ভেরিয়েবল ডিফাইন করা হচ্ছে
if (!isset($_SESSION['selected_numbers'])) {
    $_SESSION['selected_numbers'] = [];
}
if (!isset($_SESSION['history_results'])) {
    $_SESSION['history_results'] = [];
}
if (!isset($_SESSION['unique_number'])) {
    $_SESSION['unique_number'] = 1; // ইউনিক নম্বর ১ দিয়ে শুরু হবে
}

// Undo বাটন কাজ করার জন্য
if (isset($_POST['undo'])) {
    // প্রথম সংখ্যাটি selected_numbers থেকে মুছে ফেলছে
    array_shift($_SESSION['selected_numbers']);

    // history_results থেকে সর্বশেষ এন্ট্রি মুছে ফেলছে
    array_pop($_SESSION['history_results']);

    // unique_number এর মান কমানো হচ্ছে, কারণ নতুন এন্ট্রি যোগ হয়নি
    if ($_SESSION['unique_number'] > 1) {
        $_SESSION['unique_number']--;
    }
}


// Clear বাটন কাজ করার জন্য
if (isset($_POST['clear'])) {
    $_SESSION['selected_numbers'] = []; // সমস্ত সংখ্যা মুছে ফেলছে
    $_SESSION['history_results'] = []; // ফলাফলের ইতিহাস মুছে ফেলছে
    $_SESSION['unique_number'] = 1; // ইউনিক নম্বর রিসেট হচ্ছে
}

// সংখ্যা নির্বাচন করার জন্য
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['number'])) {
    $selected_number = $_POST['number'];

    // সিলেক্ট করা সংখ্যা সেশনে যোগ করা হচ্ছে
    array_unshift($_SESSION['selected_numbers'], $selected_number); // সর্বোচ্চ সংখ্যাটি প্রথমে আসবে

    // সিলেক্ট করা সংখ্যার জন্য ফলাফল বের করা হচ্ছে
    $history = $_SESSION['selected_numbers']; // ইতিহাস
    $history = array_slice($history, 0, 6); // সর্বোচ্চ ৬টি সংখ্যা

   if (count($history) >= 6) {
    // ৬টি সংখ্যা চেক করার জন্য তাদের রিভার্স করা হচ্ছে
    list($n1, $n2, $n3, $n4, $n5, $n6) = array_slice(array_reverse($history), 0, 6);





        







            // 121212,212121
            //if ($n1 > 0 && $n1 < 13 && $n2 > 12 && $n2 < 25 && $n3 > 0 && $n3 < 13 && $n4 > 12 && $n4 < 25 && $n5 > 0 && $n5 < 13
            //      && $n6 > 12 && $n6 < 25) {
            //  System.out.pri$ntl$n("(121212): 2nd and 3rd dzn (Old)");
            //} elseif ($n1 > 12 && $n1 < 25 && $n2 > 0 && $n2 < 13 && $n3 > 12 && $n3 < 25 && $n4 > 0 && $n4 < 13 && $n5 > 12
            //      && $n5 < 25 && $n6 > 0 && $n6 < 13) {
            //  System.out.pri$ntl$n("(121212): 1st and 3rd dzn (Old)");
            //} elseif ($n1 > 0 && $n1 < 13 && $n2 > 24 && $n2 < 37 && $n3 > 0 && $n3 < 13 && $n4 > 24 && $n4 < 37 && $n5 > 0
            //      && $n5 < 13 && $n6 > 24 && $n6 < 37) {
            //  System.out.pri$ntl$n("(121212): 2nd and 3rd dzn (Old)");
            //} elseif ($n1 > 24 && $n1 < 37 && $n2 > 0 && $n2 < 13 && $n3 > 24 && $n3 < 37 && $n4 > 0 && $n4 < 13 && $n5 > 24
            //      && $n5 < 37 && $n6 > 0 && $n6 < 13) {
            //  System.out.pri$ntl$n("(121212): 1st and 2nd dzn (Old)");
            //} elseif ($n1 > 12 && $n1 < 25 && $n2 > 24 && $n2 < 37 && $n3 > 12 && $n3 < 25 && $n4 > 24 && $n4 < 37 && $n5 > 12
            //      && $n5 < 25 && $n6 > 24 && $n6 < 37) {
            //  System.out.pri$ntl$n("(121212): 1st and 3rd dzn (Old)");
            //} elseif ($n1 > 24 && $n1 < 37 && $n2 > 12 && $n2 < 25 && $n3 > 24 && $n3 < 37 && $n4 > 12 && $n4 < 25 && $n5 > 24
            //      && $n5 < 37 && $n6 > 12 && $n6 < 25) {
            //  System.out.pri$ntl$n("(121212): 1st and 2nd dzn (Old)");
            //}
            //elseif ($n5 > 12 && $n5 < 25 && $n6 > 24 && $n6 < 37) {
            //  System.out.pri$ntl$n("1st and 2nd");
            //} elseif ($n5 > 24 && $n5 < 37 && $n6 > 12 && $n6 < 25) {
            //  System.out.pri$ntl$n("1st and 3rd");
            //} elseif ($n5 > 0 && $n5 < 13 && $n6 > 24 && $n6 < 37) {
            //  System.out.pri$ntl$n("1st and 2nd");
            //} elseif ($n5 > 24 && $n5 < 37 && $n6 > 0 && $n6 < 13) {
        //      System.out.pri$ntl$n("2nd and 3rd");
        //  } elseif ($n5 > 0 && $n5 < 13 && $n6 > 12 && $n6 < 25) {
        //      System.out.pri$ntl$n("1st and 3rd");
        //  } elseif ($n5 > 12 && $n5 < 24 && $n6 > 0 && $n6 < 13) {
        //      System.out.pri$ntl$n("2nd and 3rd");
        //  } elseif ($n5 > 0 && $n5 < 13 && $n6 > 0 && $n6 < 13) {
        //      System.out.pri$ntl$n("wait");
        //  } elseif ($n5 > 12 && $n5 < 25 && $n6 > 12 && $n6 < 25) {
        //      System.out.pri$ntl$n("wait");
        //  } elseif ($n5 > 24 && $n5 < 37 && $n6 > 24 && $n6 < 37) {
        //      System.out.pri$ntl$n("wait");
        //  }




            if ($n6 > 0 && $n6 < 13 && $n5 > 12 && $n5 < 25 && $n4 > 24 && $n4 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (beem)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 12 && $n6 < 25 && $n5 > 24 && $n5 < 37 && $n4 > 0 && $n4 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (beem)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 24 && $n6 < 37 && $n5 > 0 && $n5 < 13 && $n4 > 12 && $n4 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (beem)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 0 && $n6 < 13 && $n5 > 24 && $n5 < 37 && $n4 > 12 && $n4 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (beem)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 12 && $n6 < 25 && $n5 > 0 && $n5 < 13 && $n4 > 24 && $n4 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (beem)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 24 && $n6 < 37 && $n5 > 12 && $n5 < 25 && $n4 > 0 && $n4 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (beem)",
        'trigger_number' => $selected_number // Triggering number
    ];
}











        //   12
            elseif ($n6 > 0 && $n6 < 13 && $n5 > 12 && $n5 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (new)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 0 && $n6 < 13 && $n5 > 12 && $n5 < 25 && $n4 > 12 && $n4 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (new)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 0 && $n6 < 13 && $n5 > 12 && $n5 < 25 && $n4 > 12 && $n4 < 25 && $n3 > 12 && $n3 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (new)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 0 && $n6 < 13 && $n5 > 12 && $n5 < 25 && $n4 > 12 && $n4 < 25 && $n3 > 12 && $n3 < 25 && $n2 > 12
                    && $n2 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (new)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 0 && $n6 < 13 && $n5 > 12 && $n5 < 25 && $n4 > 12 && $n4 < 25 && $n3 > 12 && $n3 < 25 && $n2 > 12
                    && $n2 < 25 && $n1 > 12 && $n1 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (new)",
        'trigger_number' => $selected_number // Triggering number
    ];
}
            // 23
            elseif ($n6 > 12 && $n6 < 25 && $n5 > 24 && $n5 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (i)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 12 && $n6 < 25 && $n5 > 24 && $n5 < 37 && $n4 > 24 && $n4 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (i)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 12 && $n6 < 25 && $n5 > 24 && $n5 < 37 && $n4 > 24 && $n4 < 37 && $n3 > 24 && $n3 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (i)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 12 && $n6 < 25 && $n5 > 24 && $n5 < 37 && $n4 > 24 && $n4 < 37 && $n3 > 24 && $n3 < 37 && $n2 > 24
                    && $n2 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (i)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 12 && $n6 < 25 && $n5 > 24 && $n5 < 37 && $n4 > 24 && $n4 < 37 && $n3 > 24 && $n3 < 37 && $n2 > 24
                    && $n2 < 37 && $n1 > 24 && $n1 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (i)",
        'trigger_number' => $selected_number // Triggering number
    ];
}
            // 13
            elseif ($n6 > 0 && $n6 < 13 && $n5 > 24 && $n5 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (j)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 0 && $n6 < 13 && $n5 > 24 && $n5 < 37 && $n4 > 24 && $n4 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (j)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 0 && $n6 < 13 && $n5 > 24 && $n5 < 37 && $n4 > 24 && $n4 < 37 && $n3 > 24 && $n3 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (j)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 0 && $n6 < 13 && $n5 > 24 && $n5 < 37 && $n4 > 24 && $n4 < 37 && $n3 > 24 && $n3 < 37 && $n2 > 24
                    && $n2 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (j)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 0 && $n6 < 13 && $n5 > 24 && $n5 < 37 && $n4 > 24 && $n4 < 37 && $n3 > 24 && $n3 < 37 && $n2 > 24
                    && $n2 < 37 && $n1 > 24 && $n1 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (j)",
        'trigger_number' => $selected_number // Triggering number
    ];
}
        //   32
            elseif ($n6 > 24 && $n6 < 37 && $n5 > 12 && $n5 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (k)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 24 && $n6 < 37 && $n5 > 12 && $n5 < 25 && $n4 > 12 && $n4 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (k)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 24 && $n6 < 37 && $n5 > 12 && $n5 < 25 && $n4 > 12 && $n4 < 25 && $n3 > 12 && $n3 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (k)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 24 && $n6 < 37 && $n5 > 12 && $n5 < 25 && $n4 > 12 && $n4 < 25 && $n3 > 12 && $n3 < 25 && $n2 > 12
                    && $n2 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (k)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 24 && $n6 > 37 && $n5 > 12 && $n5 < 25 && $n4 > 12 && $n4 < 25 && $n3 > 12 && $n3 < 25 && $n2 > 12
                    && $n2 < 25 && $n1 > 12 && $n1 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (k)",
        'trigger_number' => $selected_number // Triggering number
    ];
}
            // 31
            elseif ($n6 > 24 && $n6 < 37 && $n5 > 0 && $n5 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (ll)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 24 && $n6 < 37 && $n5 > 0 && $n5 < 13 && $n4 > 0 && $n4 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (ll)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 24 && $n6 < 37 && $n5 > 0 && $n5 < 13 && $n4 > 0 && $n4 < 13 && $n3 > 0 && $n3 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (ll)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 24 && $n6 < 37 && $n5 > 0 && $n5 < 13 && $n4 > 0 && $n4 < 13 && $n3 > 0 && $n3 < 13 && $n2 > 0
                    && $n2 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (ll)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 24 && $n6 < 37 && $n5 > 0 && $n5 < 13 && $n4 > 0 && $n4 < 13 && $n3 > 0 && $n3 < 13 && $n2 > 0
                    && $n2 < 13 && $n1 > 0 && $n1 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (ll)",
        'trigger_number' => $selected_number // Triggering number
    ];
}
        //   21
            elseif ($n6 > 12 && $n6 < 25 && $n5 > 0 && $n5 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (m)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 12 && $n6 < 25 && $n5 > 0 && $n5 < 13 && $n4 > 0 && $n4 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (m)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 12 && $n6 < 25 && $n5 > 0 && $n5 < 13 && $n4 > 0 && $n4 < 13 && $n3 > 0 && $n3 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (m)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 12 && $n6 < 25 && $n5 > 0 && $n5 < 13 && $n4 > 0 && $n4 < 13 && $n3 > 0 && $n3 < 13 && $n2 > 0
                    && $n2 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (m)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 12 && $n6 < 25 && $n5 > 0 && $n5 < 13 && $n4 > 0 && $n4 < 13 && $n3 > 0 && $n3 < 13 && $n2 > 0
                    && $n2 < 13 && $n1 > 0 && $n1 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (m)",
        'trigger_number' => $selected_number // Triggering number
    ];
}
            // 112
            elseif ($n6 > 0 && $n6 < 13 && $n5 > 0 && $n5 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (n)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 0 && $n6 < 13 && $n5 > 0 && $n5 < 13 && $n4 > 12 && $n4 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (n)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 0 && $n6 < 13 && $n5 > 0 && $n5 < 13 && $n4 > 0 && $n4 < 13 && $n3 > 12 && $n3 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (n)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 0 && $n6 < 13 && $n5 > 0 && $n5 < 13 && $n4 > 0 && $n4 < 13 && $n3 > 0 && $n3 < 13 && $n2 > 12
                    && $n2 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (n)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 0 && $n6 < 13 && $n5 > 0 && $n5 < 13 && $n4 > 0 && $n4 < 13 && $n3 > 0 && $n3 < 13 && $n2 > 0
                    && $n2 < 13 && $n1 < 12 && $n1 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (n)",
        'trigger_number' => $selected_number // Triggering number
    ];
} 





// 223
            elseif ($n6 > 12 && $n6 < 25 && $n5 > 12 && $n5 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (o)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 12 && $n6 < 25 && $n5 > 12 && $n5 < 25 && $n4 > 24 && $n4 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (o)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 12 && $n6 < 25 && $n5 > 12 && $n5 < 25 && $n4 > 12 && $n4 < 25 && $n3 > 24 && $n3 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (o)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 12 && $n6 < 25 && $n5 > 12 && $n5 < 25 && $n4 > 12 && $n4 < 25 && $n3 > 12 && $n3 < 25 && $n2 > 24
                    && $n2 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (o)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 12 && $n6 < 25 && $n5 > 12 && $n5 < 25 && $n4 > 12 && $n4 < 25 && $n3 > 12 && $n3 < 25 && $n2 > 12
                    && $n2 < 25 && $n1 < 24 && $n1 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (o)",
        'trigger_number' => $selected_number // Triggering number
    ];
}








//  113
            elseif ($n6 > 0 && $n6 < 13 && $n5 > 0 && $n5 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (p)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 0 && $n6 < 13 && $n5 > 0 && $n5 < 13 && $n4 > 24 && $n4 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (p)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 0 && $n6 < 13 && $n5 > 0 && $n5 < 13 && $n4 > 0 && $n4 < 13 && $n3 > 24 && $n3 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (p)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 0 && $n6 < 13 && $n5 > 0 && $n5 < 13 && $n4 > 0 && $n4 < 13 && $n3 > 0 && $n3 < 13 && $n2 > 24
                    && $n2 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (p)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 0 && $n6 < 13 && $n5 > 0 && $n5 < 13 && $n4 > 0 && $n4 < 13 && $n3 > 0 && $n3 < 13 && $n2 > 0
                    && $n2 < 13 && $n1 > 24 && $n1 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (p)",
        'trigger_number' => $selected_number // Triggering number
    ];
}
   





            // 332
            elseif ($n6 > 24 && $n6 < 37 && $n5 > 24 && $n5 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (q)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 24 && $n6 < 37 && $n5 > 24 && $n5 < 37 && $n4 > 12 && $n4 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (q)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 24 && $n6 < 37 && $n5 > 24 && $n5 < 37 && $n4 > 24 && $n4 < 37 && $n3 > 12 && $n3 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (q)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 24 && $n6 < 37 && $n5 > 24 && $n5 < 37 && $n4 > 24 && $n4 < 37 && $n3 > 24 && $n3 < 37 && $n2 > 12
                    && $n2 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (q)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 24 && $n6 < 37 && $n5 > 24 && $n5 < 37 && $n4 > 24 && $n4 < 37 && $n3 > 24 && $n3 < 37 && $n2 > 24
                    && $n2 < 37 && $n1 > 12 && $n1 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "2nd and 3rd (q)",
        'trigger_number' => $selected_number // Triggering number
    ];
}
            // 331
            elseif ($n6 > 24 && $n6 < 37 && $n5 > 24 && $n5 < 37) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (r)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 24 && $n6 < 37 && $n5 > 24 && $n5 < 37 && $n4 > 0 && $n4 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (r)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 24 && $n6 < 37 && $n5 > 24 && $n5 < 37 && $n4 > 24 && $n4 < 37 && $n3 > 0 && $n3 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (r)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 24 && $n6 < 37 && $n5 > 24 && $n5 < 37 && $n4 > 24 && $n4 < 37 && $n3 > 24 && $n3 < 37 && $n2 > 0
                    && $n2 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (r)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 24 && $n6 < 37 && $n5 > 24 && $n5 < 37 && $n4 > 24 && $n4 < 37 && $n3 > 24 && $n3 < 37 && $n2 > 24
                    && $n2 < 37 && $n1 > 0 && $n1 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 3rd (r)",
        'trigger_number' => $selected_number // Triggering number
    ];
}
            // 221
            elseif ($n6 > 12 && $n6 < 25 && $n5 > 12 && $n5 < 25) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (s)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 12 && $n6 < 25 && $n5 > 12 && $n5 < 25 && $n4 > 0 && $n4 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (s)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 12 && $n6 < 25 && $n5 > 12 && $n5 < 25 && $n4 > 12 && $n4 < 25 && $n3 > 0 && $n3 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (s)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 12 && $n6 < 25 && $n5 > 12 && $n5 < 25 && $n4 > 12 && $n4 < 25 && $n3 > 12 && $n3 < 25 && $n2 > 0
                    && $n2 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (s)",
        'trigger_number' => $selected_number // Triggering number
    ];
} elseif ($n6 > 12 && $n6 < 25 && $n5 > 12 && $n5 < 25 && $n4 > 12 && $n4 < 25 && $n3 > 12 && $n3 < 25 && $n2 > 12
                    && $n2 < 25 && $n1 > 0 && $n1 < 13) {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "1st and 2nd (s)",
        'trigger_number' => $selected_number // Triggering number
    ];
}

            else
                {
            $_SESSION['history_results'][] = [
                'unique_id' => $_SESSION['unique_number'],
                'result' => "wait",
        'trigger_number' => $selected_number // Triggering number
    ];
}



        





        
        // ইউনিক নম্বর বাড়ানো হচ্ছে
        $_SESSION['unique_number']++;
    }
}
//unique_id test

// ইতিহাস সংগ্রহ করা হচ্ছে
$history_results = $_SESSION['history_results'];

// সাম্প্রতিক ফলাফল সংগ্রহ করা হচ্ছে
$recent_results = [];
$recent_unique_number = $_SESSION['unique_number'] - 1; // last added unique number
foreach ($history_results as $result) {
    if ($result['unique_id'] == $recent_unique_number) {
        $recent_results[] = $result;
    }
}







if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['numbers'])) {
    // Get the input numbers
    $numbers = explode("\n", $_POST['numbers']);  // Split by new line
    $numbers = array_map('trim', $numbers);  // Trim extra spaces

    // Process the numbers, e.g., log them or handle as needed
}




?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>রুলেট সিস্টেম</title>
    <style>
         body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .container {
            width: 80%;
            margin: 0 auto;
            text-align: center;
        }

        .number-btn {
            padding: 10px 15px;
            margin: 5px;
            font-size: 16px;
            cursor: pointer;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
        }

        .history {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
            color: blue;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .history span {
            margin: 5px;
            padding: 10px 15px;
            background-color: #f0f0f0;
            border-radius: 5px;
        }

        .number-btn:hover {
            background-color: #ddd;
        }

        .action-btn {
            margin-top: 20px;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
        }

        /* Draggable and Floating Table */
        .draggable-table-container {
            position: absolute;
            top: 150px;
            right: 20px;
            width: auto;
            padding: 10px;
            border: 2px solid #ddd;
            background-color: #f9f9f9;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            z-index: 1000;
            cursor: move;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            overflow-x: auto;
        }

        /* Style for the table */
        table, th, td {
            border: 1px solid black;
            font-size: 14px; /* Compact font size */
        }

        th, td {
            padding: 0.5px; /* Compact padding */
            text-align: center;
        }

        table {
            width: auto; /* Adjust to content width */
            margin-top: 5px;
        }

        /* Floating form buttons */
        .form-buttons {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .form-buttons button {
            margin: 10px;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        .form-buttons button:hover {
            background-color: #45a049;
        }

    </style>
</head>
<body>
    <div class="container">
      <!-- সংখ্যা বাটন -->
<!-- Number buttons inside the form -->
<form id="number-form" method="post">
    <div>
        <?php for ($i = 0; $i <= 36; $i++): ?>
            <button type="button" class="number-btn" value="<?php echo $i; ?>"><?php echo $i; ?></button>
        <?php endfor; ?>
    </div>
</form>

<script>
    // Handle the number button click and submit the form
    document.querySelectorAll('.number-btn').forEach(button => {
        button.addEventListener('click', function(event) {
            event.preventDefault(); // Prevent form submission
            const selectedNumber = this.value; // Get the number value from button

            // Set the selected number in a hidden input to submit it with the form
            const form = document.getElementById('number-form');
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'number'; // The name attribute should match your PHP variable
            hiddenInput.value = selectedNumber;
            form.appendChild(hiddenInput);

            // Submit the form after adding the number
            form.submit();
        });
    });
</script>





 
<!-- Multiline Number Submission Form -->
<form id="number-submit-form" method="post">
    <button type="submit" class="action-btn">Submit</button>
</form>    <textarea id="numbers-input" placeholder="Enter numbers, one per line" rows="6" required></textarea>


<script>
    // Function to simulate clicking numbers one by one
    function simulateClicks(numbers) {
        if (numbers.length === 0) return;

        // Get the number to click and find the button
        const number = numbers[0]; // Get the first number in the array
        const button = document.querySelector(`button[value='${number}']`);

        if (button) {
            button.click();  // Simulate the click
            
            // Update the textarea to show the remaining numbers
            updateTextarea(numbers);
        }

        // After a small delay, click the next number
        setTimeout(() => simulateClicks(numbers.slice(1)), 1000);  // 1 second delay between clicks
    }

    // Function to update the textarea after a click
    function updateTextarea(numbers) {
        const textarea = document.getElementById('numbers-input');
        
        // Remove the first number from the list and update the textarea content
        numbers.shift(); // Remove the first number that was clicked
        textarea.value = numbers.join("\n"); // Join remaining numbers with newline

        // Save updated numbers to localStorage
        localStorage.setItem('remainingNumbers', JSON.stringify(numbers));
    }

    // Handle the form submission
    document.getElementById('number-submit-form').addEventListener('submit', function(e) {
        e.preventDefault();

        const input = document.getElementById('numbers-input');
        const numbersString = input.value.trim();
        
        if (numbersString) {
            // Split the input by newline to get an array of numbers
            const numbers = numbersString.split('\n').map(num => num.trim()).filter(Boolean);

            // Simulate clicking the numbers one by one
            simulateClicks(numbers);

            // Store the numbers in localStorage before the process starts
            localStorage.setItem('remainingNumbers', JSON.stringify(numbers));
        }
    });

    // On page load, check if there are stored numbers
    window.onload = function() {
        const savedNumbers = localStorage.getItem('remainingNumbers');
        if (savedNumbers) {
            const numbers = JSON.parse(savedNumbers);
            const textarea = document.getElementById('numbers-input');
            textarea.value = numbers.join("\n"); // Show saved numbers in the textarea
        }
    };
</script>



    


<!-- সংখ্যা সিলেক্ট করার পর একটি মেসেজ দেখানোর জন্য -->
<?php
if (isset($_POST['number'])) {
    $selected_number = $_POST['number'];
    echo "<div class='selected-message'>আপনি সিলেক্ট করেছেন সংখ্যা: " . $selected_number . "</div>";
}
?>



<?php
// Get all history results
$history_results = $_SESSION['history_results'];

// Get the most recent unique ID
$most_recent_result = isset($history_results[count($history_results) - 1]) ? $history_results[count($history_results) - 1] : null;
$most_recent_unique_id = $most_recent_result ? $most_recent_result['unique_id'] : null;

// Get the second most recent unique ID (if exists)
$second_most_recent_result = isset($history_results[count($history_results) - 2]) ? $history_results[count($history_results) - 2] : null;
$second_most_recent_unique_id = $second_most_recent_result ? $second_most_recent_result['unique_id'] : null;

// If the most recent unique ID is the same as the second one, skip the most recent and take the next one
if ($most_recent_unique_id === $second_most_recent_unique_id) {
    // Now get the third most recent result if available
    $third_most_recent_result = isset($history_results[count($history_results) - 3]) ? $history_results[count($history_results) - 3] : null;
    $second_most_recent_unique_id = $third_most_recent_result ? $third_most_recent_result['unique_id'] : null;
}

// Get all results associated with the most recent unique ID
$most_recent_results = array_filter($history_results, function($result) use ($most_recent_unique_id) {
    return $result['unique_id'] === $most_recent_unique_id;
});

// Get all results associated with the second most recent unique ID
$second_most_recent_results = array_filter($history_results, function($result) use ($second_most_recent_unique_id) {
    return $result['unique_id'] === $second_most_recent_unique_id;
});

// Adjusting for duplicate IDs
function adjustForDuplicateIds($results) {
    $id_count = [];
    foreach ($results as &$result) {
        $id = $result['unique_id'];
        
        // Increment the count for this unique ID
        if (!isset($id_count[$id])) {
            $id_count[$id] = 0;
        }
        $id_count[$id]++;
        
        // If it's not the first occurrence, append the count (e.g., .1, .2, etc.)
        if ($id_count[$id] > 1) {
            $result['unique_id'] = $id . '.' . $id_count[$id];
        }
    }
    return $results;
}

// Apply the adjustment for duplicate IDs
$most_recent_results = adjustForDuplicateIds($most_recent_results);
$second_most_recent_results = adjustForDuplicateIds($second_most_recent_results);
?>

<?php if (!empty($most_recent_results)): ?>
    <div class="recent-result">
        <h3>সাম্প্রতিক ফলাফল:</h3>
        <div>
            <?php foreach ($most_recent_results as $result): ?>
                <p><?php echo "ফলাফল (ID: " . $result['unique_id'] . "): " . $result['result']; ?></p>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<?php if (!empty($second_most_recent_results)): ?>
    <div class="recent-result">
        <h3>সাম্প্রতিক ফলাফল ২:</h3>
        <div>
            <?php foreach ($second_most_recent_results as $result): ?>
                <p><?php echo "ফলাফল (ID: " . $result['unique_id'] . "): " . $result['result']; ?></p>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>





























        <!-- সিলেক্ট করা সংখ্যার ইতিহাস -->
<div class="history">
    <h3>ইতিহাস:</h3>
    <div>
        <?php 
        // সর্বশেষ ১৬টি সংখ্যা প্রদর্শন করা হচ্ছে
        $recent_history = array_slice($_SESSION['selected_numbers'], 0, 16); 
        foreach ($recent_history as $num): ?>
            <span><?php echo $num; ?></span>
        <?php endforeach; ?>
    </div>
<!-- </div> -->

 <!-- Undo এবং Clear বাটন -->
<form method="post">
    <button type="submit" name="undo" class="action-btn">Undo</button>
    <button type="submit" name="clear" class="action-btn">Clear</button>
</form>

<!-- ফলাফল টেবিল -->
<!-- Draggable and Floating Table -->
        <div class="draggable-table-container" id="draggableTable">
           <p>Danger Dozen সর্বমোট ফলাফল: <?php echo count($history_results); ?></p>

            <h3> </h3>
            <table>
                <thead>
                    <tr>
                        <th>ইউনিক নম্বর</th>
                        <th>ফলাফল</th>
                        <th>ট্রিগার নম্বর</th>
                        <th>টোটাল নম্বর</th>
                        <th>ব্যাখ্যা</th>
                    </tr>
                </thead>
                <tbody>



                     <script>
        // Make the table container draggable
        const draggableTable = document.getElementById('draggableTable');

        draggableTable.addEventListener('mousedown', (e) => {
            const offsetX = e.clientX - draggableTable.offsetLeft;
            const offsetY = e.clientY - draggableTable.offsetTop;

            const onMouseMove = (moveEvent) => {
                draggableTable.style.left = moveEvent.clientX - offsetX + 'px';
                draggableTable.style.top = moveEvent.clientY - offsetY + 'px';
            };

            document.addEventListener('mousemove', onMouseMove);

            document.addEventListener('mouseup', () => {
                document.removeEventListener('mousemove', onMouseMove);
            });
        });
    </script>



          <?php
// Define the ranges for "1st", "2nd", and "3rd"
$ranges = [
    "1st" => [1, 12],
    "2nd" => [13, 24],
    "3rd" => [25, 36],
];

// Helper function to check if a number is in any range
function is_in_range($number, $range) {
    return $number >= $range[0] && $number <= $range[1];
}

// Helper function to parse result ranges (e.g., "1st and 2nd")
function parse_ranges($result) {
    global $ranges;
    // Remove any extra text like "(new)", "(beem)"
    $result = preg_replace('/\s*\(.*?\)/', '', $result);
    $parts = explode("and", $result); // Split by "and"
    $valid_ranges = [];
    foreach ($parts as $part) {
        $key = trim($part);
        if (array_key_exists($key, $ranges)) {
            $valid_ranges[] = $ranges[$key];
        }
    }
    return $valid_ranges; // Return array of valid ranges
}

// Initialize variables
$previous_result = null;
$total_number = 0;

// Check for Undo or Clear button actions
if (isset($_POST['clear'])) {
    // Reset everything if the Clear button is clicked
    $history_results = [];
    $total_number = 0;
    $previous_result = null;
} elseif (isset($_POST['undo']) && !empty($history_results)) {
    // Undo the last result if the Undo button is clicked
    array_pop($history_results);
    $last_result = end($history_results);
    $total_number = $last_result ? $last_result['total_number'] : 0;
    $previous_result = $last_result;
}

// Iterate through history results
foreach ($history_results as $index => &$result) {
    $explanation = "";
    $trigger_number = $result['trigger_number'];
    $current_ranges = parse_ranges($result['result']); // Get current ranges

    if ($previous_result !== null) {
        $previous_ranges = parse_ranges($previous_result['result']); // Get previous ranges
        $in_range = false;

        // Check if the **most recent trigger number** is in any of the previous ranges
        foreach ($previous_ranges as $range) {
            if (is_in_range($trigger_number, $range)) {
                $in_range = true;
                break;
            }
        }

        // Update total and explanation based on the **first most recent trigger number**
       if ($in_range) {
            $total_number += 1;
            $explanation = "<div style='background-color: green; color: yellow; padding: 5px;'>{$trigger_number} = {$previous_result['result']} YES বাড়ানো হয়েছে।</div>";
        } else {
            $total_number -= 2;
            $explanation = "<div style='background-color: red; color: yellow; padding: 5px;'> {$trigger_number} = {$previous_result['result']} NO কমানো হয়েছে।</div>";
        }
    }


    // Update the current result
    $result['total_number'] = $total_number;
    $result['explanation'] = $explanation;

    // Set the current result as the previous for the next iteration
    $previous_result = $result;
}

// Display the updated results
   // Reverse the history results array before displaying
        $reversed_history_results = array_reverse($history_results);
        
        foreach ($reversed_history_results as $result) {
            echo "<tr>
                <td>{$result['unique_id']}</td>
                <td>{$result['result']}</td>
                <td>{$result['trigger_number']}</td>
                <td>{$result['total_number']}</td>
                <td>{$result['explanation']}</td>
            </tr>";
}
?>

        </tbody>
    </table>
</div>

    </div>
</body>
</html>
