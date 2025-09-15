<?= view('includes/header'); ?>

<?php 
$session = session();

if ($session->has('current_address')) {
    $lat_lan = json_decode($session->get('current_address'), true);
    $lat     = isset($lat_lan['geoplugin_latitude']) ? $lat_lan['geoplugin_latitude'] : 0;
    $lon     = isset($lat_lan['geoplugin_longitude']) ? $lat_lan['geoplugin_longitude'] : 0;
    $lat_lon = $lat . "_" . $lon;
}
?>

<style>
    .list-style-alph{
       list-style-type: lower-alpha;
    }
    .cmspageCSS ul, .cmspageCSS ol{
        padding-left: 30px;
    }
    .cmspageCSS p, .cmspageCSS li{
        margin: 10px 0;
    }
    .cmspageCSS h2{
    text-align: left;
    padding: 12px 0 1px 0;
    margin-top: 0;
    color: #173660;
    border-bottom: 0px solid #ececec;
    font-size: 20px;
    font-weight: 600;
    }

</style>
<div class="container">

    <ul class="listing match_list_items" id="g_search_record">
        <div class="main-section" id="notification_main_dv">
            <div class="main-section-inner">
                <div class="bread_crumb">
                    <ul>
                    <li><a href="<?= base_url(); ?>"><?= lang('App.home'); ?></a></li>
                        <li>/</li>
                        
                        <li><?= lang('App.Terms_Privacy'); ?></li>
                    </ul>
                </div>
                <div class="crlgmmain cmspageCSS">
                    <div class="crlgm" style="padding:20px;">

                        <div>
                            &nbsp;<br />
                            <h1><?= lang('App.Privacy_policy_notice'); ?><br />
                                &nbsp;</h1><br />

<p> We hereby inform you that <b>Canchita Tech Services, S. A. de C. V.</b> (hereinafter
<b>CANCHITA</b>) with address at <b>Prisciliano Sánchez Number 759, Colonia
Americana in Guadalajara, Jalisco. Mexico</b>, has established a privacy policy in
accordance with Article 16 of the Mexican Constitution, as well as 1st and 2nd of
the Federal Law on Protection of Personal Data Held by Private Parties (Ley
Federal de Protección de Datos Personales en Posesión de los Particulares), this
in order to comply with the Law when giving to know how we use and store the
information that is shared with us.</p>
<p>You can contact our staff responsible for the protection and processing of data
collected directly by electronic means, such as cell phone, website, forms, social
networks, etc., at the following email address: <a href="mailto:privacy@canchita.club"><b>privacy@canchita.club.</b></a></p>
<p>In this regard, we inform you of the following:</p>

<h2>1.- PURPOSES FOR THE USE OF YOUR PERSONAL DATA</h2>
<p>We will use the personal data that we collect from you for the following purposes,
which are necessary for the provision of our services and the operation of the
platform:</p>
<ol style="list-style-type: lower-alpha">
<li>a. Create your access account, and integrate it into our database;</li>
<li>b. Register events and generate participation and integration to them;</li>
<li>c. Participate in chats, blogs, and social networks within the platform;</li>
<li>d. Verify, correct and update your personal data;</li>
<li>e. Purchasing our products and services online;</li>
<li>f. Exchange photos of participation in events;</li>
<li>g. Carry out the payment and billing process for the products or services you
purchase;</li>
<li>h. Send, documentation related to the organization, integration, participation
and awards in the events (certificates, recognitions, diplomas, photographs,
etc.);</li>
<li>i. Inform about the status of your order, and if applicable, any changes to the
delivery date;</li>
<li>j. Request and receive authorization from parents or guardians, where
appropriate, for the participation of minors in events and promotions;</li>
<li>k. Respond doubts, claims, opinions and their respective follow-up;</li>
<li>l. Monitor the quality of our products and services; and;</li>
<li>m. Update our databases.</li>
</ol>
<p>
Additionally, we will use your personal information for the following purposes,
named secondary purposes, which are not necessary for the requested service,
but which allow and facilitate us to provide you with better care and service:</p>
<ul>
    <li>a. To send you advertising, invitations to events and exhibitions, as well as the
benefits derived from our special campaigns;</li>
    <li>b. To know your preferences to offer you products and services appropriate to
them; and</li>
    <li>c. To prepare surveys, statistical and market studies;</li>
</ul>
<p>In case you do not want your personal data to be used for these purposes, we
would appreciate that you claim your ARCO rights (Derechos ARCO), explained in
detail in the section <b><i>“V. ARCO rights, (DERECHOS ARCO). Method for you to
access, rectify, cancel or oppose to the use of your personal data</i></b></p>
<p>The refusal to use your personal data for these purposes may not be a reason for
us to deny you the services and products you request or contract with us.</p>
<p>We inform you that in accordance with the applicable Legislation (Federal Law on
the Protection of Personal Data Held by Private Parties, its Regulations and the
Guidelines of the Privacy Notice/(Ley Federal de Protección de Datos Personales
en Posesión de los Particulares) <b>“CANCHITA”</b> may transfer your personal data
without the need to obtain your consent to:</p>
<ul>
    <li>a. Third parties with whom “CANCHITA” maintains a contract for technical,
logistical, repair, update and maintenance support for our platform as well as
everything related to your online purchases;</li>
    <li>b. Third parties, consultants or auditors for the execution or evaluation of
monitoring processes, compliance with applicable legislation, compliance
with our policies, procedures, guidelines, manuals or internal protocols.</li>
</ul>
<p>These people may not use the information provided by “CANCHITA” in a manner
other than that established in this Privacy Notice.</p>
<p>Transfers of Personal Data will be made under strict security measures, in
accordance with the principles contained in the applicable Legislation.</p>

<h2>2.- PERSONAL DATA WE COLLECT AND USE ABOUT YOU</h2>
<p>To carry out the purposes described in this privacy notice, we will use the following
personal data</p>
<p><b><i>Full name, age; gender; address; sports training, kinship (in the case of
minors represented by their parents or guardians); private email; telephone
number, as well as billing information and billing mail, if applicable.</i></b></p>
<p><b>“CANCHITA”</b> will keep your personal information in controlled databases with
limited access.</p>
<p>Your personal data will be treated based on the principles of legality, consent,
information, quality, purpose, loyalty, proportionality and responsibility in terms of
the applicable legislation.</p>
<p>The confidentiality of your personal data will be maintained by effectively
establishing and maintaining administrative, technical and physical security
measures to prevent damage, loss, alteration, destruction, use, access or improper
disclosure.</p>
<p>We inform you that when purchasing a product online, bank details will be
requested, which will be handled in a secure and confidential manner, since we
use SSL security certificates signed by a valid certifying entity, which are created
by an encryption algorithm SHA256 implemented under the secure protocol TLS
1.2 in such a way that the information sent is transmitted encrypted to ensure its
protection.</p>
<p>To verify that you are in a protected environment, make sure that a “padlock” figure
or the letter “S” appears in the navigation bar (“https”://).</p>
<h2>3.- THE USE OF TRACKING TECHNOLOGIES ON OUR WEBSITE</h2>
<p>We inform you that our website uses cookies, web beacons and other technologies
through which it is possible to monitor your behavior as an Internet user, provide
you with a better service and user experience when browsing our page, as well as
offer you new products. and services based on your preferences.</p>
<p>The personal data that we obtain from these tracking technologies are the
following: browsing time, browsing time on our website, sections consulted, and
internet pages accessed prior to ours.</p>
<p>Likewise, we inform you that your personal data obtained through these
technologies will only be shared with third parties that provide us with technical
services.</p>
<h2>4.- DISCLOSURE OF CHANGES TO THIS PRIVACY NOTICE</h2>
<p>This Privacy Notice may undergo modifications, changes or updates derived from
new legal requirements; of our own needs for the products or services we offer; of
our privacy practices; changes in our business model, or other causes.</p>
<p>We assure you to keep you informed through our website www.canchita.club,
about the changes that this Privacy Notice may undergo.</p>
<h2>5.- ARCO RIGHTS, (DERECHOS ARCO). METHOD FOR YOU TO ACCESS,
RECTIFY, CANCEL, OR OPPOSE TO THE USE OF YOUR PERSONAL DATA.</h2>
<p>You have rights over your personal data provided to <b>“CANCHITA”</b>.</p>
<p>These rights are known under the acronym ARCO: Access, Rectification,
Cancellation and Opposition.</p>
<ul>
    <li>a. Access: Right to know what personal data we have about you; what we use
them for; and the conditions of use that we give them.</li>
    <li>b. Rectification: Right to request the correction of your personal information in
case it is outdated, inaccurate or incomplete.</li>
    <li>c. Cancellation: Right to delete your data from our records or databases when
you consider that they are not being used in accordance with the principles,
duties and obligations provided for in the regulations; and;</li>
    <li>d. Opposition: Right to oppose the use of your personal data for specific
purposes.</li>
</ul>

<h2>6.- METHOD FOR YOU TO REVOKE YOUR CONSENT TO THE USE OF YOUR
PERSONAL DATA</h2>
<p>You can revoke your consent that, if applicable, you have given us for the
processing of your personal data. However, it is important that you keep in mind
that not in all cases we will be able to attend to your request or terminate the use
immediately, since it is possible that due to some legal obligation we will be forced
to continue processing your personal data.</p>
<p>Likewise, you must consider that, for certain purposes, the revocation of your
consent will imply that we cannot continue providing the service you requested, or
the termination of your relationship with us.</p>
<p>To revoke your consent you must submit your request via email:
<a href="mailt0=privacy@canchita.club"><b>privacy@canchita.club.</b></a></p>
<p>The request will be written in free format and must be submitted, accompanied by
a copy of your official identification with signature.</p>
<p>For the answer of doubts, you can use the email of our Privacy Officer:
<a href="mailt0=privacy@canchita.club"><b>privacy@canchita.club.</b></a></p>
<h2>7.- METHOD FOR YOU TO LIMIT THE USE OR DISCLOSURE OF YOUR
PERSONAL INFORMATION</h2>
<p>In order for you to limit the use and disclosure of your personal information, we
offer you the following options:</p>
<ol>
<li>a. Your registration in the exclusion list named "Public Registry to Avoid
Advertising", so that your personal data is not processed for marketing,
advertising or commercial prospecting purposes by us.</li>
<li>b. For more information about this registry, you can consult the Internet portal
of the Federal Consumer Protection Agency / Procuraduría Federal del
Consumidor, (PROFECO) www.profeco.gob.mx, or contact it directly.</li>
<li>c. Use the link to cancel your subscription found within the messages you
receive from “CANCHITA” via email.</li>
<li>d. By means of a letter addressed to our Privacy Officer, which must be
submitted to the following address: <b>Prisciliano Sánchez Number 759,
Colonia Americana in Guadalajara, Jalisco. Mexico, or send it to the
email <a href="mailt0=privacy@canchita.club">privacy@canchita.club</a>.</b></li>
</ol>
<p>The letter must contain and include the following:</p>
<ol>
    <li>i. The full name of the holder and its email address and (or) address to
receive the response to his request.</li>
    <li>ii. A clear, precise and specific description of the Personal Data on which you
wish to exercise any of the aforementioned rights, as well as the detail of
any element or document that facilitates the location of the personal data.</li>
    <li>iii. Legible copy of a valid official identification of the holder and, in the case of
a procedure carried out by a legal representative, a power of attorney
signed by 2 witnesses or a copy of the corresponding public instrument
must also be attached, as well as a copy of the official identification of the
person acting as legal representative.</li>
    <li>iv. In case that you require an ARCO Right to Rectification of Personal Data,
the documentation that supports the request must be attached.</li>
</ol>
<p>Once your request is received, our Privacy Officer will analyze it and, in
accordance with the terms established by the Legislation, will have the following
deadlines to complete the information and resolve:</p>
<ol>
    <li>a. 5 business days to request information and/or additional documentation to
follow up, and to prove your identity.</li>
    <li>b. 10 business days after delivery, for you to meet the request. Otherwise, your
request will be deemed not submitted.</li>
    <li>c. 20 business days, counted from the time the requirements are met, for our
Privacy Officer to issue a resolution whose origin, partially or totally, will be
notified to you by the means of contact that you have established in your
request.</li>
    <li>d. 15 business days for our Privacy Officer to execute the resolution.</li>
</ol>
<p>The terms and deadlines indicated in the previous paragraphs may be extended
only once if necessary, notifying you through the contact options that you have
established.</p>
<p>The revocation and exercise of the ARCO Rights will be free, and you must cover
only the justified shipping costs, or the cost of reproduction in copies or other
formats established in your request.</p>
<p><b>Information about the National Institute of Transparency, Access to
Information and Protection of Personal Data (INAI / Instituto Nacional de
Transparencia, Acceso a la Información y Protección de Datos Personales).</b></p>
<p>If you consider that your rights related to the protection of your personal data has
been affected by any conduct or omission for us, or presumes any violation of the
provisions set forth in the Federal Law on Protection of Personal Data Held by
Private Parties, their regulations and other applicable regulations, you may send
your disagreement or complaint to the National Institute of Transparency, Access to
Information and Protection of Personal Data (INAI). For more information, we
suggest you visit its official website <a href="www.inai.org.mx">www.inai.org.mx</a></p>
<b>Consent to the processing of your personal data</b>
<p>□ I give my consent for my personal data to be treated in accordance with the
provisions of this privacy notice.</p>
<p><b>DATE OF LAST UPDATE: October 22, 2022</b></p>





                        </div>
                    </div>
                </div>
            </div>
        </div>
    </ul>
</div>


<?= view('includes/footer_js'); ?>

<?= view('includes/loginpopup'); ?>
