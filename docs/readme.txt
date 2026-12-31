templateName

Returns the lower-case name of the template with the given ID, with spaces replaced by underscores.

<body class="[[*template:templateName]]"> -> <body class="test_template">

It also works as a snippet:

[[templateName? &input=`3`]]

If there is no template with that ID the snippet returns blank. MODX ignores a blank from an output modifier and shows the ID itself, so [[*template:templateName]] gives 0 on a page that has no template.

Needs MODX 2.8.10 or newer, or MODX 3, and PHP 7.4 or newer.

AUTHOR: Jason Carney, DashMedia.com.au
