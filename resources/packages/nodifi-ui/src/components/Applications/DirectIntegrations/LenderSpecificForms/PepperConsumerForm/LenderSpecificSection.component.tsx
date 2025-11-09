import { Autocomplete, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import {
  LendersIntegrationsPepperEnumApplicantNccpBalloonRepaymentIntent,
  LendersIntegrationsPepperEnumApplicantNccpLoanRepaymentMethod,
  LendersIntegrationsPepperEnumApplicantNccpLoanRequirement,
  LendersIntegrationsPepperEnumApplicantNccpLoanTermSuitability,
  LendersIntegrationsPepperEnumApplicantNccpRefinancePurpose,
  LendersIntegrationsPepperEnumApplicantNccpRepaymentImpact,
  LendersIntegrationsPepperEnumRiskTier,
  LendersIntegrationsPepperEnumSubmissionTarget,
} from '@nodifi/types';
import { Controller, useFormContext } from 'react-hook-form';
import { AutocompleteField, FieldWrapper, LayoutGrid, ToggleButtonField } from '../../../../../components';
import { YesNoOptions } from '../../../../../constants';
import { PepperConsumerSchemaType } from '../../../../../schemas/LenderSpecificData.schema';

export const LenderSpecificSection = () => {
  const { control, register, watch } = useFormContext<PepperConsumerSchemaType>();

  const whatIsThePurposeOfThisApplication = watch('whatIsThePurposeOfThisApplication');
  const whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoanValue = watch(
    'whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan'
  );
  const isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoanValue = watch(
    'isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan'
  );
  const whyDoesThisLoanTermSuitYourRequirementsValue = watch('whyDoesThisLoanTermSuitYourRequirements');
  const howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChangeValue = watch(
    'howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange'
  );
  const whyAreYouLookingAtRefinancingOtherValue = watch('whyAreYouLookingAtRefinancingOther');
  const whyAreYouLookingAtRefinancingValue = watch('whyAreYouLookingAtRefinancing');
  const howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreValue = watch(
    'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore'
  );
  const howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOtherValue = watch(
    'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther'
  );
  const anyForeseeableChangesImpactingLoanRepaymentValue = watch('anyForeseeableChangesImpactingLoanRepayment');
  const displayRefinancingQuestionsValue = watch('displayRefinancingQuestions');
  const displayIncreaseInLoanAmountForFinancingCostOfInsuranceValue = watch(
    'displayIncreaseInLoanAmountForFinancingCostOfInsurance'
  );
  const displayBalloonPaymentQuestionsValue = watch('displayBalloonPaymentQuestions');
  const displayIsTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoanValue = watch(
    'displayIsTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan'
  );

  return (
    <Stack direction={{ xs: 'column', md: 'row' }} spacing={3}>
      <Stack spacing={2} maxWidth={230} width={'100%'}>
        <Typography variant="h3">Lender Specific</Typography>
        <Typography color="text.secondary">Data required specifically by this lender.</Typography>
      </Stack>

      <Stack flexGrow={1} spacing={3}>
        <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, md: 4 }}>
          <FieldWrapper
            label="Submission Target"
            fieldId="submissionTarget"
            labelAdornment={
              <Typography variant="small" fontStyle={'italic'}>
                Required
              </Typography>
            }
            renderField={() => (
              <ToggleButtonField control={control} name={'submissionTarget'}>
                <ToggleButton value={LendersIntegrationsPepperEnumSubmissionTarget.Draft}>
                  {LendersIntegrationsPepperEnumSubmissionTarget.Draft}
                </ToggleButton>
                <ToggleButton value={LendersIntegrationsPepperEnumSubmissionTarget.Credit}>
                  {LendersIntegrationsPepperEnumSubmissionTarget.Credit}
                </ToggleButton>
              </ToggleButtonField>
            )}
          />
          <FieldWrapper
            label={'Risk Tier'}
            fieldId={`riskTier`}
            renderField={(error, id) => (
              <AutocompleteField
                control={control}
                disableClearable
                name={`riskTier`}
                options={Object.values(LendersIntegrationsPepperEnumRiskTier)}
                id={id}
                error={error}
                fullWidth
              />
            )}
          />
        </LayoutGrid>

        <Stack>
          <Typography variant="label">What is the purpose of this application?</Typography>
          <Typography>{whatIsThePurposeOfThisApplication}</Typography>
        </Stack>

        <Stack>
          <Typography variant="label">Why does this loan term suit your requirements?</Typography>
          <FieldWrapper
            fieldId="whyDoesThisLoanTermSuitYourRequirements"
            disableHelperText
            renderField={() => (
              <Controller
                name={`whyDoesThisLoanTermSuitYourRequirements`}
                control={control}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    onChange={(_, data) => {
                      onChange(data);
                    }}
                    value={value}
                    options={Object.values(LendersIntegrationsPepperEnumApplicantNccpLoanTermSuitability)}
                    renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
          {whyDoesThisLoanTermSuitYourRequirementsValue ===
            LendersIntegrationsPepperEnumApplicantNccpLoanTermSuitability.Other && (
            <FieldWrapper
              fieldId={'whyDoesThisLoanTermSuitYourRequirementsOther'}
              label={''}
              disableHelperText
              renderField={(error, id) => (
                <TextField
                  id={id}
                  {...register('whyDoesThisLoanTermSuitYourRequirementsOther')}
                  error={error}
                  placeholder="Other reason"
                />
              )}
            />
          )}
        </Stack>
        <Stack>
          <Typography variant="label">What are you looking for in your loan?</Typography>
          <FieldWrapper
            fieldId="whatAreYouLookingForInYourLoan"
            disableHelperText
            renderField={() => (
              <Controller
                name={`whatAreYouLookingForInYourLoan`}
                control={control}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    onChange={(_, data) => {
                      onChange(data);
                    }}
                    value={value}
                    multiple
                    options={Object.values(LendersIntegrationsPepperEnumApplicantNccpLoanRequirement)}
                    renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        </Stack>

        {anyForeseeableChangesImpactingLoanRepaymentValue && (
          <Stack>
            <Typography variant="label">
              What type of change is expected which may adversely impact your ability to repay the loan?
            </Typography>
            <FieldWrapper
              fieldId="whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan"
              disableHelperText
              renderField={() => (
                <Controller
                  name={`whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan`}
                  control={control}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      onChange={(_, data) => {
                        onChange(data);
                      }}
                      value={value}
                      options={Object.values(LendersIntegrationsPepperEnumApplicantNccpRepaymentImpact)}
                      renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                    />
                  )}
                />
              )}
            />
          </Stack>
        )}
        {anyForeseeableChangesImpactingLoanRepaymentValue &&
          whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoanValue ===
            LendersIntegrationsPepperEnumApplicantNccpRepaymentImpact.Other && (
            <Stack>
              <FieldWrapper
                fieldId={'howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange'}
                label={
                  'How does the applicant(s) intend to meet their loan repayments following the planned or anticipated change?'
                }
                counter
                length={
                  howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChangeValue.length
                }
                maxLength={1000}
                renderField={(error, id) => (
                  <TextField
                    id={id}
                    {...register(
                      'howDoesTheApplicantIntendToMeetTheirLoanRepaymentsFollowingThePlannedOrAnticipatedChange'
                    )}
                    error={error}
                    multiline
                    rows={3}
                  />
                )}
              />
            </Stack>
          )}

        {displayIncreaseInLoanAmountForFinancingCostOfInsuranceValue && (
          <Stack>
            <Typography variant="label">
              Are you aware that financing the cost of insurances or add-ons will increase the loan amount and interest
              paid over the loan term?
            </Typography>
            <FieldWrapper
              fieldId="areYourAwareThatFinancingTheCostOfInsurancesOrAddonsWillIncreaseTheLoanAmountAndInterestPaidOverTheLoanTerm"
              disableHelperText
              renderField={() => (
                <Controller
                  name={`areYourAwareThatFinancingTheCostOfInsurancesOrAddonsWillIncreaseTheLoanAmountAndInterestPaidOverTheLoanTerm`}
                  control={control}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      onChange={(_, data) => {
                        onChange(data?.value);
                      }}
                      isOptionEqualToValue={(option, value) => option.value === value.value}
                      value={YesNoOptions.find((o) => o.value === value) ?? null}
                      options={YesNoOptions}
                      renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                    />
                  )}
                />
              )}
            />
          </Stack>
        )}

        {displayBalloonPaymentQuestionsValue && (
          <Stack>
            <Typography variant="label">
              Do you understand and acknowledge that you will be required to make a large payment (balloon payment) at
              the end of the loan and will pay interest on the balloon over the term of the loan?
            </Typography>

            <FieldWrapper
              fieldId="doYouUnderstandAndAcknowledgeThatYouWillBeRequiredToMakeALargeBalloonPaymentAtTheEndOfTheLoanTermAndWillPayInterestOnTheBalloonOverTheTermOfTheLoan"
              disableHelperText
              renderField={() => (
                <Controller
                  name={`doYouUnderstandAndAcknowledgeThatYouWillBeRequiredToMakeALargeBalloonPaymentAtTheEndOfTheLoanTermAndWillPayInterestOnTheBalloonOverTheTermOfTheLoan`}
                  control={control}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      onChange={(_, data) => {
                        onChange(data?.value);
                      }}
                      isOptionEqualToValue={(option, value) => option.value === value.value}
                      value={YesNoOptions.find((o) => o.value === value) ?? null}
                      options={YesNoOptions}
                      renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                    />
                  )}
                />
              )}
            />
          </Stack>
        )}

        {displayBalloonPaymentQuestionsValue && (
          <Stack>
            <Typography variant="label">
              What do you intend to do at the end of the loan term with the balloon payment?
            </Typography>
            <FieldWrapper
              fieldId="whatDoYouIntendToDoAtTheEndOfTheLoanTermWithTheBalloonPayment"
              disableHelperText
              renderField={() => (
                <Controller
                  name={`whatDoYouIntendToDoAtTheEndOfTheLoanTermWithTheBalloonPayment`}
                  control={control}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      onChange={(_, data) => {
                        onChange(data);
                      }}
                      value={value}
                      options={Object.values(LendersIntegrationsPepperEnumApplicantNccpBalloonRepaymentIntent)}
                      renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                    />
                  )}
                />
              )}
            />
          </Stack>
        )}

        {displayRefinancingQuestionsValue && (
          <Stack spacing={2}>
            <Stack>
              <Typography variant="label">Why are you looking at refinancing?</Typography>
              <FieldWrapper
                fieldId="whyAreYouLookingAtRefinancing"
                disableHelperText
                renderField={() => (
                  <Controller
                    name={`whyAreYouLookingAtRefinancing`}
                    control={control}
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        onChange={(_, data) => {
                          onChange(data);
                        }}
                        value={value}
                        options={Object.values(LendersIntegrationsPepperEnumApplicantNccpRefinancePurpose)}
                        renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                )}
              />
            </Stack>
            {whyAreYouLookingAtRefinancingValue ===
              LendersIntegrationsPepperEnumApplicantNccpRefinancePurpose.Other && (
              <FieldWrapper
                fieldId={'whyAreYouLookingAtRefinancingOther'}
                label={'Please provide more details to support above answer.'}
                counter
                length={whyAreYouLookingAtRefinancingOtherValue.length}
                maxLength={1000}
                renderField={(error, id) => (
                  <TextField
                    id={id}
                    {...register('whyAreYouLookingAtRefinancingOther')}
                    error={error}
                    multiline
                    rows={3}
                  />
                )}
              />
            )}
          </Stack>
        )}

        {displayIsTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoanValue && (
          <Stack>
            <Typography variant="label">
              Is the applicant planning to retire before the completion of the loan?
            </Typography>
            <FieldWrapper
              fieldId="isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan"
              disableHelperText
              renderField={() => (
                <Controller
                  name={`isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan`}
                  control={control}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      onChange={(_, data) => {
                        onChange(data?.value);
                      }}
                      isOptionEqualToValue={(option, value) => option.value === value.value}
                      value={YesNoOptions.find((o) => o.value === value) ?? null}
                      options={YesNoOptions}
                      renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                    />
                  )}
                />
              )}
            />
          </Stack>
        )}

        {!!isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoanValue && (
          <Stack>
            <Typography variant="label">
              How would the applicant propose to repay the loan if he/she is 65 years old or more?
            </Typography>
            <FieldWrapper
              fieldId="howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore"
              disableHelperText
              renderField={() => (
                <Controller
                  name={`howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore`}
                  control={control}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      onChange={(_, data) => {
                        onChange(data);
                      }}
                      value={value}
                      options={Object.values(LendersIntegrationsPepperEnumApplicantNccpLoanRepaymentMethod)}
                      renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                    />
                  )}
                />
              )}
            />
            {howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreValue ===
              LendersIntegrationsPepperEnumApplicantNccpLoanRepaymentMethod.Other && (
              <FieldWrapper
                fieldId={'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther'}
                label={''}
                counter
                length={howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOtherValue.length}
                maxLength={1000}
                renderField={(error, id) => (
                  <TextField
                    id={id}
                    multiline
                    rows={3}
                    {...register('howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther')}
                    placeholder="Other reason"
                  />
                )}
              />
            )}
          </Stack>
        )}
      </Stack>
    </Stack>
  );
};
