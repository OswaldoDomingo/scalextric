<?php
/**
 * /var/www/miguel/helpers/ParticipationNumber.php
 */
class ParticipationNumber {
    public static function generate(string $name, string $email): string {
        $initials = '';
        $words = explode(' ', trim($name));
        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper($word[0]);
            }
        }

        $hash = substr(strtoupper(md5($email)), 0, 4);
        $random = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);

        return $initials . '-' . $hash . '-' . $random;
    }

    public static function generateUnique(string $name, string $email, Registration $registrationModel): string {
        $number = self::generate($name, $email);
        $attempts = 0;
        while ($registrationModel->numberExists($number) && $attempts < 100) {
            $number = self::generate($name, $email);
            $attempts++;
        }
        return $number;
    }
}