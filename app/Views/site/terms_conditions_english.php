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
                            
                            <h1>                  <?= lang('App.TERMS AND CONDITIONS'); ?> <br />
                                &nbsp;</h1><br />
                            <h2><b>PLEASE READ THESE TERMS CAREFULLY, BEFORE USING OUR
SERVICES. PLEASE NOTE: THESE TERMS CONTAIN A MANDATORY
ARBITRATION CLAUSE AND A CLASS ACTION WAIVER. BY LINKING TO
THESE TERMS AND USING OUR SERVICES THEN YOU EXPRESSLY
WAIVE YOUR RIGHT TO BRING CLAIMS OUTSIDE OF ARBITRATION,
NON-INDIVIDUALIZED COMPENSATION CLAIMS (INCLUDING
PARTICIPATION IN A CLASS ACTION) AND AT TRIAL. IF YOU DO NOT
AGREE TO THESE TERMS, YOU MAY NOT ACCESS OR OTHERWISE USE
THE SERVICES.</b></h2>
<h2>1.- WELCOME</h2>
<p>We welcome you to <b>CANCHITA.CLUB, MEXICO</b>. if you visit
<a href="<?php echo base_url(); ?>">https://canchita.club/</a>, or use our mobile apps available on App Store and Google
Play, you accept these conditions.</p>
<p>Please read them carefully. In addition, when you use any present or future service
of <b>"CANCHITA TECH SERVICES, S.A. DE C.V."</b>, you will also be subject to the
guidelines and conditions applicable to our services.</p>
<h2>2.- PRIVACY</h2>
<p>Please review our <b>Privacy Policy</b>, which also regulates your visit to
<a href="<?php echo base_url(); ?>">https://canchita.club/</a>, to understand our practices.</p>
<p>The User must read, understand and accept all conditions established on this
General Terms and Conditions and in the <b>Privacy Policy</b>, as well as in the other
documents incorporated therein by reference, prior to registering as a User of the
services offered and/or or provided by <b>"CANCHITA TECH SERVICES, S. A. DE
C.V."</b>, hereinafter and for the purposes of this contract <b>"CANCHITA"</b>.
</p>
<h2>3.- ACCEPTANCE OF POLICIES</h2>
<p>The access to our site, or the use of our mobile apps available on App Store and
Google Play, and/or the direct or indirect use of the Services offered under any
circumstances, implies full, immediate and express acceptance by the User, of all
the policies established in the General Conditions and their Annexes, and other
policies and principles incorporated therein by reference.
</p>
<p>This contract describes the general terms and conditions (hereinafter, the "General
Terms and Conditions") applicable to the use and enjoyment of the services offered
by <b>"CANCHITA TECH SERVICES, S.A. DE C.V."</b>, (hereinafter, "the Services")
within the site https://canchita.club/, or makes use of our mobile apps available on
the App Store and Google Play, <b>"CANCHITA TECH SERVICES, S.A. DE C.V."</b>
and the Site will be referred to on the Site and in these General Terms and
Conditions, indistinctly, as <b>"CANCHITA"</b>. Any person who wishes to access and/or
use the site or services may do so subject to the General Terms and Conditions,
together with all other policies and principles that regulates <b>"CANCHITA"</b> and that
are incorporated herein by reference.</p>
<h2>4.- NO ACCEPTANCE OF POLICIES ABSTENTION OF USE</h2>
<p><b>ANY INDIVIDUAL OR ENTITY PERSON WHO DECIDES NOT TO ACCEPT THE
TOTALITY OF THE GENERAL TERMS AND CONDITIONS, SAME WHICH HAVE
A MANDATORY AND BINDING CHARACTER, MUST REFRAIN FROM USING,
TAKING ADVANTAGE OF OR EXPLOITING THE SITE AND/OR THE SERVICES,
WITHOUT EXISTING ANY LEGAL LIABILITY FOR "CANCHITA".
</b></p>
<h2>5.- PROHIBITIONS OF USE BY MINORS AND PERSONS UNDER LEGAL
RESTRICTIONS</h2>
<p>The Services are only available for persons over the age of 18 years and that they
also have full and total legal capacity to contract and be bound. People who do not
have that legal capacity will not be able to use the services, <u>as well as minors who
do not have the authorization of their parents or guardians;</u> or Users of
<b>"CANCHITA"</b> who have been temporarily suspended or permanently disabled. In
case of registering a User as a Company, they must have the capacity and/or legal
representation necessary both to contract on behalf of such entity and to bind it
under the terms of this Agreement.
</p>
<p><b><u>The services, as well as the mobile apps available in the App Store and
Google Play, may not be used by those people whose condition or legal
situation in their country prevents them from accessing said technologies,
either by judicial determination or conviction.
</u></b></p>
<h2>6.- REGISTRATION OF USER</h2>
<p>In order to register as a user, it is mandatory to complete the registration form. You
must complete all fields with valid data to be able to use the services provided by
<b>“CANCHITA”</b>. The User must complete it, with his personal information in an
exact, precise and true manner (hereinafter, the "Personal Data") and assumes the
commitment to update and/or rectify the Personal Data as necessary.
</p>
<h2>7.- USE OF DATA</h2>
<p>If we become aware that information provided may be false or inaccurate, and this
situation implies affectation for third parties, <b>“CANCHITA”</b> is totally relieved of any
commercial or legal responsibility in this regard, since the information that each
user provides is his sole responsibility.
</p>
<p>The User authorizes <b>“CANCHITA”</b> to use various means to identify his personal
data, the User assumes the obligation to review, rectify and keep it updated.
<b>“CANCHITA”</b> is NOT responsible for the certainty and veracity of the Personal
Data of its Users. Users guarantee and are responsible, in any case, for the
veracity, accuracy, validity and authenticity of their Personal Data.</p>
<p><b>“CANCHITA”</b> may request any proof, evidence and/or additional data in order to
corroborate the Personal Data, as well as to temporarily suspend or definitively
terminate those Users whose data could not be confirmed, or turn out to be false.
or inaccurate. In these cases of disqualification, all published articles or services
will be removed, as well as the offers made, without this generating any right to
compensation, nor implying any responsibility for <b>“CANCHITA”</b>.</p>
<h2>8.- RESPONSIBILITY FOR THE DATA PROVIDED</h2>
<p>In addition to the above, if generated to third parties or <b>“CANCHITA”</b> any legal
conflict, or any liability of a commercial, legal, civil, administrative, mercantile or
even criminal nature, as a result of the User having provided false or inaccurate
information or data, the User himself will be solely and directly responsible for the
damages generated to third parties or <b>“CANCHITA”</b>, as a consequence of the lack
of veracity or accuracy in the information provided, as well as in the quality and
delivery conditions of the services offered.</p>
<p>The foregoing because <b>“CANCHITA”</b>, is limited to providing a platform, mobile
apps available on the App Store and Google Play, for third parties to interact with
others, for the organization and celebration of tournaments and sporting events,
creation and organization of teams and leagues, as well as for the dissemination of
images, videos and digital content in general related to said events, content whose
exclusive responsibility is the person who shares it on the platform.</p>
<h2>9.- ACCESS TO PERSONAL ACCOUNT</h2>
<p>The User will access his personal account ("Account") by entering his username or
email next to the chosen personal password ("Security Key"). The User is obliged
to maintain the confidentiality of his Security Key, since he is solely responsible for
the misuse that is given to it.</p>
<p>Given this, simply registering as a user of <b>“CANCHITA”</b>, It will also imply full
acceptance and knowledge of the General Terms and Conditions of Use of the site.
</p>
<p>The Account is personal, unique and non-transferable, and it is forbidden for the
same User to register or have more than one Account. In the event that
"CANCHITA" detects different Accounts that contain matching or related data, it
may cancel, suspend or disable them without any legal responsibility for
<b>“CANCHITA”</b>.
</p>
<h2>10.- RESPONSIBILITY FOR USE OF THE PERSONAL ACCOUNT.</h2>
<p>The User will be responsible for all the operations carried out with his personal
account and access key, as well as for the information, data and services that are
offered through it, since access to it is restricted to the entry and use of his
password, of exclusive knowledge and responsibility of the User. The User agrees
to notify <b>“CANCHITA”</b> immediately and by suitable and reliable means, any
unauthorized use of your personal account and access key, as well as the entry by
unauthorized third parties to it. It is clarified that the sale, assignment or transfer of
the personal account and access key under any title is prohibited, conduct that
constitutes a direct cause for suspension and, where appropriate, disqualification of
the personal account and access key y without liability for <b>“CANCHITA”</b>.</p>
<p>Any information or content that is published or transmitted through the platform is
the sole responsibility of the person who disseminates it.</p>
<p><b>“CANCHITA”</b> holds the right to reject any application for registration or to cancel a
previously accepted registration, without being obliged to communicate or explain
the reasons for its decision and without this generating any right to compensation
or compensation, a condition that the User accepts with the I only enter the
platform.
</p>
<h2>11.- MODIFICATIONS</h2>
<p>The User accepts that <p>“CANCHITA”</p> may unilaterally modify these General Terms
and Conditions at any time by making the modified terms public on the Site.</p>
<p>All modified terms will enter into force 10 (ten) days after their publication. Said
modifications will be communicated by <b>“CANCHITA”</b> to users who in their Account
Settings “CANCHITA” have indicated that they wish to be notified of changes to
these Terms and Conditions. Any user who does not agree with the modifications
made by <b>“CANCHITA”</b> must request the cancellation of the account.</p>
<p>The use of the site and/or its services implies full acceptance of these General
Terms and Conditions of use of “CANCHITA”.
</p>
<h2>12.- RULES FOR PUBLISHING</h2>
<p>By posting content or comments on the Site, the user expressly consents that any
use of language, images or content in general, that affect, discriminate, or defame
third parties, or could attack beliefs, social status, gender reasons, political
positions, health or economic situation is prohibited.
</p>
<p><u>The User declares that he has read, understood and accepted all theTerms and
Conditions of use of our service, platform and apps.</u></p>
<p><b>“CANCHITA”</b> will have the right to require Users who offer their services on the
platform, according to the criteria it deems pertinent, to report on full compliance
with the clients of the conditions, quality, price and characteristics of the services
they offer. The User must offer for sale, the services in the appropriate categories
and subcategories.
</p>
<p>The publications may include descriptive texts, graphics, videos, audio,
photographs and other content and conditions relevant to contracting the service
provided; <u>that they do not violate any provision of this agreement or other present
or future policies established by <b>“CANCHITA”</b>, neither laws, regulations,
international treaties or any other national or foreign regulation or legal provision.</u></p>
<p>The User accepts that failure to comply with the provisions of the preceding
paragraph constitutes a direct cause for suspension and, where appropriate,
disqualification of the account without liability for <b>“CANCHITA”</b>.</p>
<h2>13.- SERVICES</h2>
<p>The service offered by the supplier must be accurately described as to its
relevant conditions and characteristics. It is understood and presumed that by
including the good or service in "CANCHITA", the User accepts that he has the
intention and the right to sell the service offered by him, or is empowered to do so
by its owner and is available as immediate. It is established that the prices of the
published services must be expressed with VAT included when applicable, and in
legal tender.
</p>
<h2>14.- CONTENT MANAGEMENT</h2>
<p><b>“CANCHITA”</b> may unilaterally remove any publication or content that is offensive,
false, discriminatory, as well as any other that could generate conflicts or
misunderstandings.</p>
<p>Content means any written, photographic, video, illustrated or other multimedia
content; data means any piece of information expressed in computer and
machine-readable terms.
</p>
<p><b>“CANCHITA”</b> may prevent the publication of any content and even delete it, if it
interprets, at its sole discretion, that the image and/or description do not comply
with these General Terms and Conditions, are contrary to other present or future
policies of <b><u>“CANCHITA”</u></b> laws, regulations, international treaties or any other
regulation or national or foreign legal provision.</p>
<p>The user grants to <b>“CANCHITA”</b> a free authorization and without time limit to
publish and/or adapt the images and descriptions included in your publications, on
all your sites, social networks and/or by any means that <b>“CANCHITA”</b> uses for
communication.</p>
<p><b>“CANCHITA”</b> also has an intellectual property protection policy (hereinafter "the
policy"), aimed at ensuring that the published articles and services do not infringe
the intellectual and industrial property rights and/or any other rights of third parties.
The participants of "the policy" or those who are rights holders may identify and
request the removal of those articles that in their opinion infringe or violate their
rights.</p>
<h2>15.- INTELLECTUAL PROPERTY POLICY</h2>
<p>If <b>“CANCHITA”</b> suspects that an illegal activity or infringement of intellectual or
industrial property rights is being committed or has been committed, <b>“CANCHITA”</b>
holds the right to take all the measures it deems appropriate, which may include
giving limited access to the participants of "the policy" and other holders of these
rights to some of their personal data as described in the Privacy Policy .
</p>
<h2>16.- PERSONAL INFORMATION</h2>
<p>To use the Services offered by <b>“CANCHITA”</b>, Users must provide certain personal
data. Your personal information is processed and stored on servers or magnetic
media that maintain both physical and technological security and protection
standards. For more information on the privacy of Personal Data and cases in
which it will be disclosed, you can consult our Privacy Policy.</p>
<h2>17.- LIMITATION OF LIABILITY</h2>
<p>Given that “CANCHITA” is exclusively a meeting point for third parties to interact
with others, for the organization and celebration of sports tournaments and events,
creation and organization of teams and leagues, as well as for the dissemination of
images, videos and digital content in general related to said events, is NOT
responsible for conflicts of any kind that may arise from said activities when carried
out by third parties.</p>
<p>As mentioned above, <b>“CANCHITA”</b> only makes available to Users a virtual space
that allows them to get organized Through Internet.</p>
<p>Any activity contrary to the Law or these terms of use will be investigated by
<b>“CANCHITA”</b> and the offender may be sanctioned with the suspension or
cancellation of the offer and even of his registration as a User of <b>“CANCHITA”</b>
and/or in any other way that it deems pertinent, without prejudice to the legal
actions that may result from the configuration of infractions, crimes or
contraventions, including the moral and civil damages that it may cause to the
offering Users.
</p>
<h2>18.- RESTRICTIONS</h2>
<p>It is NOT allowed any illegal action or use of devices, software, or other means
tending to interfere or afecte with both the activities and operation of <b>“CANCHITA”</b>,
including hacking or reverse engineering practices, even if carried out for profit.</p>
<p>Any interference, attempt or activity that violates or is contrary to the laws on
intellectual property rights and/or the prohibitions stipulated in these terms will
make the person responsible liable for the pertinent legal actions, and the
sanctions provided for in this agreement, as well as making him responsible to
indemnify the damages caused.</p>
<p>Including other measures, <b>“CANCHITA”</b> may warn, temporarily suspend or
definitively disable a User's Account or a publication, apply a sanction that
negatively impacts the reputation of a User, initiate the actions it deems pertinent
and/or suspend the provision of its Services if:</p>
<h2>19.- ILLEGAL ACTS</h2>
<p>(a) Any law is broken, or any of the stipulations of the General Terms and
Conditions and other policies of <b>“CANCHITA”</b> ; (b) if you breach your
commitments as a User; (c) if incurred at the discretion of <b>“CANCHITA”</b> in
malicious or fraudulent conduct or acts; (d) the identity of the User could not be
verified or any information provided by the User was erroneous; (and)
<b>“CANCHITA”</b> understood that the publications or other actions may be a cause of
responsibility for the User who published them, for <b>“CANCHITA”</b> or for other Users
in general.</p>
<p>In addition, the User must refrain from falsifying the information or manipulating it
maliciously, in such a way that it shows erroneous facts or contrary to what the
data itself demonstrates, as well as avoiding using them to transgress any national
or international law or the rights of third parties.
</p>
<p>In the case of the suspension of a User, whether temporary or permanent, all
articles or services that were published will be unilaterally removed from the
system.
</p>
<p><b>“CANCHITA”</b> recommends acting with prudence and common sense when
carrying out operations with other Users. The User must also bear in mind the risks
of contacting minors or people using a false identity.“CANCHITA” will NOT be
responsible for carrying out activities with other Users based on the trust placed in
the system or the Services provided by <b>“CANCHITA”</b>.</p>
<p>In the event that one or more Users or any third party initiates any kind of claim or
legal action against other Users, each and every one of the Users involved in said
claims or actions exempts <b>“CANCHITA”</b> from any responsibility. and its directors,
managers, employees, agents, operators, representatives and proxies.
</p>
<h2>20.- OTHER FACTS</h2>
<p><b>“CANCHITA”</b> is not responsible for any damage, harm or loss to the User caused
by failures in the system, on the server or on the Internet.</p>
<p><b>“CANCHITA”</b> is not responsible for any virus that could infect the User's
equipment as a result of access, use or examination of its website or as a result of
any transfer of data, files, images, texts, or audio contained therein.</p>
<p>Users may NOT impute any responsibility or demand payment for lost profits, by
virtue of damages resulting from technical difficulties or failures in the systems or
on the Internet. <b>“CANCHITA”</b> does not guarantee continuous or uninterrupted
access and use of its site.</p>
<p>The system may eventually be unavailable due to technical difficulties or Internet
failures,maintenance, update or for any other circumstance beyond <b>“CANCHITA”</b>;
in such cases, efforts will be made to restore it as quickly as possible without any
type of responsibility being attributed to it. <b>“CANCHITA”</b> will not be responsible for
any errors or omissions contained in its website.</p>
<h2><b>“CANCHITA”</b></h2>
<p><b>“CANCHITA”</b> holds the right to modify, change, add, or eliminate the current rates,
at any time, which will be notified to the Users.</p>
<p><b>“CANCHITA”</b> assumes no obligation to verify the veracity or accuracy of the
comments posted on the platform, and is not responsible neither, for the comments
posted there, for the trust placed in the Users, or in any comment expressed about
said User within the site, or through any other means, or for the purchase or sale
offers that Users make taking into account said reputation or comments.
</p>
<h2>22.- RESERVATION ON CONTENT</h2>
<p><b>“CANCHITA”</b> holds the right to edit and/or delete those comments or descriptions
that are considered inappropriate, racist, discriminatory or offensive. <b>“CANCHITA”</b>
maintains the right to exclude those Users who are the subject of negative
comments from different sources.</p>
<p>The contents of the screens related to the services of <b>“CANCHITA”</b> as well as the
programs, software, source code, scripts, databases, networks, files, multimedia,
etc., that allow the User to access and use his Account and personal key, are
exclusive property of <b>“CANCHITA”</b> and are protected by the laws and international
copyright treaties, trademarks, patents, models and industrial designs. The
improper use and total or partial reproduction of said contents are prohibited,
unless expressly authorized in writing by <b>“CANCHITA”</b>.
</p>
<p>The Site may contain links to other websites or redirect to third party pages, which
does NOT indicate that they are owned, supervised or operated by <b>“CANCHITA”</b>.
</p>
<p><b>“CANCHITA”</b> has no control over such sites, for that reason it will NOT be
responsible for the contents, materials, actions and/or services provided by them,
nor for damages or losses caused by the use of these, whether caused directly or
indirectly. The presence of links to other websites does NOT imply in any way a
partnership, relationship, approval, endorsement of <b>“CANCHITA”</b> to said sites or
their contents.</p>
<h2>23.- RESPONSIBILITY OF USER</h2>
<p>The User will keep in peace and safe to <b>“CANCHITA”</b>, as well as its subsidiaries,
controlled and/or controlling companies, officers, directors, successors,
administrators, representatives and employees, for any claim or legal actions
initiated by other Users, third parties or by any Organization, related to their
activities on the Site, compliance and/or non-compliance with the General Terms
and Conditions or other Policies, as well as with respect to any violation of laws or
rights of third parties.</p>
<p>To this end, the User EXPRESSLY authorizes <b>“CANCHITA”</b> so that at your free
choice and in accordance with your interests, accept or reject: i) intervene and
represent you in said claims, being able to enter into transactional agreements that
you deem appropriate and that tend to avoid higher costs and/or avoid eventual
contingencies without limitation, in your name and representation; ii) in the event of
any affectation imputed to a User, the User will provide all the financial means
necessary to recover the expenses incurred by "CANCHITA", which may include
the fees of the specialists, lawyers and intervening advisors and the legal costs in a
reasonable amount, and/or iii) collaborate with the competent authorities in order to
safeguard the integrity and security of the Community and that of its users.</p>
<h2>24.- TRANSMISSION OF PERSONAL DATA</h2>
<p>Users expressly authorize “CANCHITA” to communicate any Personal Data about
its users in order to comply with applicable regulations and cooperate with the
competent authorities to the extent that we discretionally deem necessary and
appropriate in relation to any investigation of an illegal or fraud, infringement of
industrial property rights or intellectual, or other activity that is illegal or that may
expose “CANCHITA” or its users to any legal liability.
</p>
<p>We may modify these terms at any time. Unless we state otherwise, changes will
be effective from the date they are posted on this page or any subsequent page, so
please check the Terms regularly for changes and we will notify you by email or we
will display a notice on our platform.</p>
<h2>25.- APPLICABLE LAWS AND JURISDICTION</h2>
<p>This agreement will be governed in all its points by the laws in force in the Mexican
Republic, in particular regarding data messages, electronic contracting and
electronic commerce will be governed by the provisions of the respective federal
legislation. Any controversy derived from this agreement, its existence, validity,
interpretation, scope or compliance, will be submitted to the applicable laws and
the competent Courts</p>
<p>For the interpretation, fulfillment and execution of this contract, the parties
expressly submit to the jurisdiction of the competent courts of the State of Jalisco,
consequently expressly renouncing any jurisdiction that may correspond to them
due to their present or future domicile.</p>
<h2>26.- RATES FOR USE</h2>
<p>Use of some of the features of our Platform is free, although we may charge fees
for other features. We may in the future implement a new fee or modify an existing
fee for certain current or future features of our Platform.
</p>
<p>If we implement a new or changed fee, we will notify you in advance, for example
by posting the changes on our Platform or by sending you an email.</p>
<p>Organizers may impose fees related to particular parts of the Platform, such as
membership fees for a League or Team or an event fee for a <b>“CANCHITA”</b>.
Organizers may have their own refund policies. Payments to the organizers are
made through a third-party payment service provider, offline or through any other
method established by the organizer. Payments to organizers are not accepted
through Our Platform at this time.</p>
<p>The conventional address of <b>"CANCHITA TECH SERVICES, S.A. DE C.V."</b> is
located at <b>PRISCILIANO SANCHEZ NO. 759, COL. AMERICANA,
GUADALAJARA, JALISCO, CP 44160, MEXICO</b>.</p>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </ul>
</div>


<?= view('includes/footer_js'); ?>

<?= view('includes/loginpopup'); ?>
