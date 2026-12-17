<?php
function e($v)
{
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}
function asset($file, $alt)
{
    $path = 'assets/images/' . $file;
    if (is_file(__DIR__ . '/' . $path)) {
        echo '<img src="' . e($path) . '" alt="' . e($alt) . '">';
    } else {
        echo '<span class="placeholder">' . e($alt) . ' <small>' . e($file) . '</small></span>';
    }
}
function formFields($kind)
{
?>
    <input type="hidden" name="csrf"
           value="<?= e($_SESSION['csrf']) ?>">

    <input type="hidden" name="kind"
           value="<?= e($kind) ?>">

    <?php if ($kind === 'enquiry'): ?>

        <!-- Name Field -->

        <div class="floating-field">

            <input id="enquiry-name"
                   name="name"
                   placeholder=" "
                   autocomplete="name"
                   maxlength="100"
                   required>

            <label for="enquiry-name">Name</label>

        </div>

        <!-- Phone Number Field -->

        <div class="floating-field">

            <input id="enquiry-phone"
                   name="phone"
                   type="tel"
                   placeholder=" "
                   autocomplete="tel"
                   maxlength="25"
                   required>

            <label for="enquiry-phone">
                Phone number
            </label>

        </div>

        <!-- Email Field -->

        <div class="floating-field">

            <input id="enquiry-email"
                   name="email"
                   type="email"
                   placeholder=" "
                   autocomplete="email"
                   maxlength="254"
                   required>

            <label for="enquiry-email">Email</label>

        </div>

    <?php else: ?>

        <input name="name"
               aria-label="Name"
               placeholder="Name"
               autocomplete="name"
               maxlength="100"
               required>

        <input name="phone"
               type="tel"
               aria-label="Phone number"
               placeholder="Phone number"
               autocomplete="tel"
               maxlength="25"
               required>

        <input name="email"
               type="email"
               aria-label="Email"
               placeholder="Email"
               autocomplete="email"
               maxlength="254"
               required>

    <?php endif; ?>

    <?php if ($kind === 'contact'): ?>

        <textarea name="message"
                  aria-label="Message"
                  placeholder="Message"
                  maxlength="2000"
                  required></textarea>

    <?php endif; ?>

    <button class="btn" type="submit">
        <?= $kind === 'contact'
            ? 'Submit Form'
            : 'Get Cost Sheet' ?>
    </button>

<?php
}
    function flash($kind)
     {
     if (isset($_SESSION['flash'][$kind])) {
        [$status, $message] = $_SESSION['flash'][$kind];
        unset($_SESSION['flash'][$kind]);
        echo '<p role="status" class="notice ' . e($status) . '">' . e($message) . '</p>';
    }
 }
    
function accordion($items, $open = 0)
{
    $icons = [
        'Business Parks' => 'building-2',
        'Shopping & Leisure' => 'shopping-bag',
        'Hospitals' => 'hospital',
        'Education' => 'graduation-cap',
        'Connectivity' => 'route'
    ];

    foreach ($items as $i => $item) {

        $title = $item[0];

        $icon = $icons[$title] ?? null;

        $class = $icon ? 'location-card' : '';

        echo '<details class="' . $class . '" '
            . ($icon ? 'name="location-category" ' : '')
            . ($i === $open ? 'open' : '') . '>';

        echo '<summary>';

        if ($icon) {
            echo '<i data-lucide="' . e($icon) . '"
                     class="location-icon"></i>';
        }

        echo '<span>' . e($title) . '</span>';

        echo '</summary>';

        echo '<div class="answer">'
            . nl2br(e($item[1])) .
            '</div>';

        echo '</details>';
    }
}


/* =========================================
   JOURNEY CONTACT FORM FIELDS
========================================= */

function journeyFormFields($kind)
{
    $prefix = $kind === 'site_visit'
        ? 'visit'
        : 'contact';

    $today = new DateTimeImmutable(
        'today',
        new DateTimeZone('Asia/Kolkata')
    );
?>

    <input type="hidden"
           name="csrf"
           value="<?= e($_SESSION['csrf']) ?>">

    <input type="hidden"
           name="kind"
           value="<?= e($kind) ?>">

    <!-- NAME -->

    <div class="journey-field">

        <i data-lucide="user"></i>

        <input type="text"
               id="<?= e($prefix) ?>-name"
               name="name"
               placeholder=" "
               autocomplete="name"
               maxlength="100"
               required>

        <label for="<?= e($prefix) ?>-name">
            Your name
        </label>

    </div>

    <!-- PHONE -->

    <div class="journey-field">

        <i data-lucide="phone"></i>

        <input type="tel"
               id="<?= e($prefix) ?>-phone"
               name="phone"
               placeholder=" "
               autocomplete="tel"
               maxlength="25"
               required>

        <label for="<?= e($prefix) ?>-phone">
            Phone number
        </label>

    </div>

    <!-- EMAIL -->

    <div class="journey-field">

        <i data-lucide="mail"></i>

        <input type="email"
               id="<?= e($prefix) ?>-email"
               name="email"
               placeholder=" "
               autocomplete="email"
               maxlength="254"
               required>

        <label for="<?= e($prefix) ?>-email">
            Email address
        </label>

    </div>

    <?php if ($kind === 'site_visit'): ?>

        <!-- VISIT DATE AND TIME -->

        <div class="journey-date-time">

            <div class="journey-choice">

                <label for="visit-date">
                    Preferred date
                </label>

                <div class="journey-choice-input">

                    <i data-lucide="calendar-days"></i>

                    <input type="date"
                           id="visit-date"
                           name="visit_date"
                           min="<?= e($today->format('Y-m-d')) ?>"
                           required>

                </div>

            </div>

            <div class="journey-choice">

                <label for="visit-time">
                    Preferred time
                </label>

                <div class="journey-choice-input">

                    <i data-lucide="clock"></i>

                    <select id="visit-time"
                            name="visit_time"
                            required>

                        <option value="">Select time</option>

                        <option value="morning">
                            9 AM - 12 PM
                        </option>

                        <option value="afternoon">
                            12 PM - 3 PM
                        </option>

                        <option value="evening">
                            3 PM - 6 PM
                        </option>

                    </select>

                </div>

            </div>

        </div>

    <?php else: ?>

        <!-- MESSAGE -->

        <div class="journey-field journey-message">

            <i data-lucide="message-square"></i>

            <textarea id="<?= e($prefix) ?>-message"
                      name="message"
                      placeholder=" "
                      maxlength="2000"
                      required></textarea>

            <label for="<?= e($prefix) ?>-message">
                Your message
            </label>

        </div>

    <?php endif; ?>

    <!-- SUBMIT BUTTON -->

    <button type="submit"
            class="btn journey-submit">

        <span>
            <?= $kind === 'site_visit'
                ? 'Request Site Visit'
                : 'Submit Enquiry' ?>
        </span>

        <i data-lucide="arrow-right"></i>

    </button>

<?php
}
