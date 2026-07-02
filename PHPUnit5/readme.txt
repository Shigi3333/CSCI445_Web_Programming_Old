CSCI 445 Intro to Web Development
Derek Suzumoto
PHPUnit5 Readme
1) When using $_SERVER["PHP_SELF"], the url that the user has in their browser is directly echoed into the HTML of the page.
For regular users, this isn't an issue, but if a mallicious user encodes something that executes a mallicious script of
some kind, and gets other users to click that link, they can execute client-side scripts on other users' computers. Wrapping
any use of this variable in the function htmlspecialchars() will pevent HTML characters from being rendered in a compilable
way.
2) Ensuring that all form data is correct is extremely important for maintaining the health of a webapp's model. Double-checking
that all inputs are valid on both ends helps prevent update anomalies that could result in double-booking or stock being sold
to nobody, etc. Ensuring no malicious or incorrect data is passed to the model, and that all the data fits the constraints of the
database once submitted, are important redundencies.