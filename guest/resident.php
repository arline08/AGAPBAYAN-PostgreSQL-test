<?php
require_once __DIR__.'/database.php';
function resident_action(bool $register, callable $action): mixed {
    $name=guest_value('full_name'); $contact=guest_value('contact');
    $pin=$_POST['pin']??'';
    if (!guest_post_ok() || strlen($name)<2 || strlen($name)>150 || !preg_match('/^09[0-9]{9}$/D',$contact) || !is_string($pin) || !preg_match('/^[0-9]{8,12}$/D',$pin)) throw new RuntimeException('Enter a valid name, contact and 8–12 digit PIN.');
    if (time()-(int)($_SESSION['resident_attempt']??0)<3) throw new RuntimeException('Please wait before trying again.');
    $_SESSION['resident_attempt']=time();
    $db=guest_db('resident_auth'); $db->beginTransaction();
    try {
        // Serialize attempts for the same normalized identity across PHP sessions.
        $s=$db->prepare("SELECT pg_advisory_xact_lock(hashtextextended(lower(trim(CAST(? AS text))) || ':' || CAST(? AS text),0))"); $s->execute([$name,$contact]);
        $s=$db->prepare('SELECT * FROM public.get_guest_login(CAST(? AS varchar),CAST(? AS varchar))'); $s->execute([$name,$contact]); $u=$s->fetch();
        if ($register && !$u) {
            $s=$db->prepare('SELECT public.register_guest_profile(CAST(? AS varchar),CAST(? AS varchar),CAST(? AS varchar))'); $s->execute([$name,$contact,password_hash($pin,PASSWORD_BCRYPT)]); $id=(int)$s->fetchColumn();
        } else {
            if (!$u || ($u['locked_until'] && strtotime($u['locked_until'])>time())) { $db->commit(); throw new RuntimeException('Unable to verify profile. Check details or try again later.'); }
            $id=(int)$u['profile_id']; $ok=password_verify($pin,$u['pin_hash']);
            $s=$db->prepare('CALL public.sp_guest_login_result(CAST(? AS integer),CAST(? AS boolean))'); $s->execute([$id,$ok?'true':'false']);
            if (!$ok) { $db->commit(); throw new RuntimeException('Unable to verify profile. Check details or try again later.'); }
        }
        $result=$action($db,$id); $db->commit(); return $result;
    } catch(Throwable $e) { if($db->inTransaction()) $db->rollBack(); throw $e; }
}
function resident_fields(): void { ?>
<label>Full name<input name="full_name" required maxlength="150" autocomplete="name" value="<?=ge(guest_value('full_name'))?>"></label>
<label>Contact number<input name="contact" required pattern="09[0-9]{9}" maxlength="11" inputmode="tel" autocomplete="tel" value="<?=ge(guest_value('contact'))?>"></label>
<label>Personal PIN (8–12 digits)<input type="password" name="pin" required pattern="[0-9]{8,12}" minlength="8" maxlength="12" inputmode="numeric" autocomplete="off"></label>
<?php }
