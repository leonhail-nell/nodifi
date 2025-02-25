<!DOCTYPE html>
<html lang=en>
<head>
    <title>Credit Paper</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.48.0/apexcharts.min.css" />
    <link href="{{ url('assets/css/pdf.css') }}" rel="stylesheet">
    <link href="{{ url('assets/fonts/inter/inter.css') }}" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.48.0/apexcharts.min.js"></script>
    <script src="{{ url('assets/js/ApexTree.min.js') }}"></script>
</head>
<body>
    <x-credit-papers.section :section="$sections->coverPage">
        <x-credit-papers.cover :credit-paper="$creditPaper" />
    </x-credit-papers.section>

    <x-credit-papers.section :section="$sections->tableOfContents">
        <x-credit-papers.table-of-contents :credit-paper="$creditPaper" :part-tree="$partTree" />
    </x-credit-papers.section>

    <x-credit-papers.section :section="$sections->brokerContactDetails">
        <x-credit-papers.broker-details :credit-paper="$creditPaper" />
    </x-credit-papers.section>

    <x-credit-papers.section :section="$sections->purpose">
        <x-credit-papers.introduction :credit-paper="$creditPaper" />
    </x-credit-papers.section>

    <x-credit-papers.section :section="$sections->clientOverview">
        <x-credit-papers.client-overview :creditPaper="$creditPaper" :part-tree="$partTree" />
    </x-credit-papers.section>

    <x-credit-papers.section :section="$sections->consolidatedGroup">
        <x-credit-papers.consolidated-group :creditPaper="$creditPaper" :part-tree="$partTree" />
    </x-credit-papers.section>

    <x-credit-papers.section :section="$sections->businessStructureTree">
        <x-credit-papers.entity-structures :credit-paper="$creditPaper" />
    </x-credit-papers.section>

    <x-credit-papers.section :section="$sections->proposedScenario">
        <x-credit-papers.proposed-facilities :credit-paper="$creditPaper" />
    </x-credit-papers.section>

    <x-credit-papers.section :section="$sections->businessDetails">
        <x-credit-papers.businesses :credit-paper="$creditPaper" />
    </x-credit-papers.section>

    <x-credit-papers.annexures-title :credit-paper="$creditPaper" />

    <x-credit-papers.section :section="$sections->feasibility">
        <x-credit-papers.calculators :credit-paper="$creditPaper" />
    </x-credit-papers.section>

    <x-credit-papers.section :section="$sections->peopleDetails">
        <x-credit-papers.people :credit-paper="$creditPaper" />
    </x-credit-papers.section>

    <x-credit-papers.section :section="$sections->formulas">
        <x-credit-papers.formulas :credit-paper="$creditPaper" :formulas="$formulas" />
    </x-credit-papers.section>
</body>
</html>
