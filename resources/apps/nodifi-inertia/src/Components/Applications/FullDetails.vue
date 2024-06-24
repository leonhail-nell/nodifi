<script setup lang="ts">
import { BasicDetails, GridItem } from '@/Components';
import { formatDate } from '@/Services/string';

defineProps<{
  person: App.Data.Applications.PersonData;
}>();
</script>

<template>
  <BasicDetails :person="person" />

  <div class="grid-col-2 grid gap-6 md:grid-cols-4">
    <GridItem v-if="person.gender" title="Gender" :value="person.gender" />
    <GridItem v-if="person.maritalStatus" title="Marital Status" :value="person.maritalStatus" />
    <GridItem v-if="person.numberOfDependants" title="Dependants" :value="person.numberOfDependants" />
    <GridItem v-if="person.ageOfDependants" title="Age of Dependants" :value="person.ageOfDependants" />

    <div class="col-span-4"></div>

    <GridItem
      v-if="person.primaryCountryOfCitizenship"
      title="Primary country of Citizenship"
      :value="person.primaryCountryOfCitizenship"
    />
    <GridItem
      v-if="person.secondaryCountryOfCitizenship"
      title="Secondary Country of Citizenship"
      :value="person.secondaryCountryOfCitizenship"
    />
    <GridItem v-if="person.visa" title="Visa Number" :value="person.visa" />
    <GridItem v-if="person.visaExpiry" title="Visa Expiry" :value="formatDate('dd/MM/yyyy', person.visaExpiry)" />

    <div class="col-span-4"></div>

    <GridItem v-if="person.driversLicenceNumber" title="Drivers Licence Number" :value="person.driversLicenceNumber" />
    <GridItem
      v-if="person.driversLicenceCardNumber"
      title="Licence Card Number"
      :value="person.driversLicenceCardNumber"
    />
    <GridItem v-if="person.driversLicenceState" title="Licence State" :value="person.driversLicenceState" />
    <GridItem v-if="person.medicareNumber" title="Medicare Number" :value="person.medicareNumber" />
    <GridItem v-if="person.medicarePositionOnCard" title="Position on Card" :value="person.medicarePositionOnCard" />
    <GridItem
      v-if="person.medicareExpiry"
      title="Medicare Expiry"
      :value="formatDate('dd/MM/yyyy', person.medicareExpiry)"
    />
    <GridItem v-if="person.medicareColourOfCard" title="Colour on Card" :value="person.medicareColourOfCard" />
    <GridItem v-if="person.passportNumber" title="Passport Number" :value="person.passportNumber" />
    <GridItem v-if="person.passportCountryOfIssue" title="Country of Issue" :value="person.passportCountryOfIssue" />
    <GridItem
      v-if="person.passportExpiry"
      title="Passport Expiry"
      :value="formatDate('dd/MM/yyyy', person.passportExpiry)"
    />

    <div class="col-span-4"></div>

    <GridItem v-if="person.creditStatus" title="Credit Status" :value="person.creditStatus" />
    <GridItem
      v-if="person.comprehensiveCreditScore"
      title="Comprehensive Credit Score"
      :value="person.comprehensiveCreditScore"
      class="col-span-3"
    />
    <GridItem v-if="person.previousBankrupt" title="Previous Bankrupt?" :value="person.previousBankrupt" />
    <GridItem v-if="person.bankruptcyStatus" title="Bankruptcy Status" :value="person.bankruptcyStatus" />
    <GridItem
      v-if="person.bankruptcyDeclaredDate"
      title="Date Declared"
      :value="formatDate('dd/MM/yyyy', person.bankruptcyDeclaredDate)"
    />
    <GridItem
      v-if="person.bankruptcyDischargeDate"
      title="Date Discharged"
      :value="formatDate('dd/MM/yyyy', person.bankruptcyDischargeDate)"
    />
  </div>
</template>
