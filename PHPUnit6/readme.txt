CSCI 445 Intro to Web Development
Derek Suzumoto
PHPUnit6 README
1) Rather than storing passwords as a plaintext entry in our database, having them hashed and salted would ensure that even
in the event of a data breach, the passwords stolen by a malicious entity would be useless, as they would not know the
necessary decryption scheme.
2) 2FA or other redundant multi-device access methods provide a huge line of defense to accounts, since it requires a thief
to steal both your physical property and digital information, which is significantly harder. SSH keys and other cryptography
key methods also provide device-specific fingerprints for signing on, which can be used to verify a user and recover their
password safely, too. The worst possible practice would to just send the password to any account a user requests to know.
3) Keeping "remember me" functionality to off as the default option for a user while signing in, and asking them to confirm
if they want their login info saved to the device minimizes the chance of a user leaving their account signed in on a public
device by mistake. 
4) Minimizing the obtrusiveness and size of cookies, as well as ensuring they have expiration dates that are reasonable, is
important, as a bloat of cookies and cached browsing data on a user's computer can slow performance on their system, and
leaving behind a bunch of junk on their drive is inconsiderate at best, possibly dangerous depending on the cached data.
Web applications are also more efficient when they are stateless, and using lots of cookies to transfer data between pages,
instead of using requests and responses, will cause massive performance drops.
5)HTTPS is the secure version of HTTP, where connections are end to end encrypted by default.