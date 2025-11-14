import { Autocomplete, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import {
  EnablementDirectIntegrationsEnumsLenderSpecificForm,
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
import { useLenderSpecificForm } from '../../../../../hooks';
import { PepperConsumerSchemaType } from '../../../../../schemas';

export const LenderSpecificSection = () => {
  const { control, register, watch } = useFormContext<PepperConsumerSchemaType>();
  const { getValidation } = useLenderSpecificForm(EnablementDirectIntegrationsEnumsLenderSpecificForm.PepperConsumer);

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
            error={!!getValidation('Submission Target')}
            errorMessage={getValidation('Submission Target')}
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
            error={!!getValidation('Risk Tier')}
            errorMessage={getValidation('Risk Tier')}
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
            labelAdornment={
              <Typography variant="small" fontStyle={'italic'}>
                Required
              </Typography>
            }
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
            error={!!getValidation('Why Does This Loan Term Suit Your Requirements')}
            errorMessage={getValidation('Why Does This Loan Term Suit Your Requirements')}
            renderField={(error, id) => (
              <Controller
                name={`whyDoesThisLoanTermSuitYourRequirements`}
                control={control}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    onChange={(_, data) => {
                      onChange(data ?? null);
                    }}
                    value={value}
                    options={Object.values(LendersIntegrationsPepperEnumApplicantNccpLoanTermSuitability)}
                    renderInput={(params) => <TextField {...params} {...field} inputRef={ref} error={error} id={id} />}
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
              error={!!getValidation('Why Does This Loan Term Suit Your Requirements Details')}
              errorMessage={getValidation('Why Does This Loan Term Suit Your Requirements Details')}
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
            error={!!getValidation('What are you looking for in your loan?')}
            errorMessage={getValidation('What are you looking for in your loan?')}
            renderField={(error, id) => (
              <Controller
                name={`whatAreYouLookingForInYourLoan`}
                control={control}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    onChange={(_, data) => {
                      onChange(data ?? null);
                    }}
                    value={value}
                    multiple
                    disableCloseOnSelect
                    options={Object.values(LendersIntegrationsPepperEnumApplicantNccpLoanRequirement)}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} id={id} />}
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
              error={!!getValidation('What Type of Change is Expected')}
              errorMessage={getValidation('What Type of Change is Expected')}
              renderField={(error, id) => (
                <Controller
                  name={`whatTypeOfChangeIsExpectedWhichMayAdverselyImpactYourAbilityToRepayTheLoan`}
                  control={control}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      onChange={(_, data) => {
                        onChange(data ?? null);
                      }}
                      value={value}
                      options={Object.values(LendersIntegrationsPepperEnumApplicantNccpRepaymentImpact)}
                      renderInput={(params) => (
                        <TextField {...params} {...field} inputRef={ref} error={error} id={id} />
                      )}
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
                error={!!getValidation('What Type of Change is Expected Details')}
                errorMessage={getValidation('What Type of Change is Expected Details')}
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
              error={!!getValidation('Insurances Cost Disclaimer')}
              errorMessage={getValidation('Insurances Cost Disclaimer')}
              renderField={(error, id) => (
                <Controller
                  name={`areYourAwareThatFinancingTheCostOfInsurancesOrAddonsWillIncreaseTheLoanAmountAndInterestPaidOverTheLoanTerm`}
                  control={control}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      onChange={(_, data) => {
                        onChange(data?.value ?? null);
                      }}
                      isOptionEqualToValue={(option, value) => option.value === value.value}
                      value={YesNoOptions.find((o) => o.value === value) ?? null}
                      options={YesNoOptions}
                      renderInput={(params) => (
                        <TextField {...params} {...field} inputRef={ref} error={error} id={id} />
                      )}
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
              error={!!getValidation('Balloon Payment Disclaimer')}
              errorMessage={getValidation('Balloon Payment Disclaimer')}
              renderField={(error, id) => (
                <Controller
                  name={`doYouUnderstandAndAcknowledgeThatYouWillBeRequiredToMakeALargeBalloonPaymentAtTheEndOfTheLoanTermAndWillPayInterestOnTheBalloonOverTheTermOfTheLoan`}
                  control={control}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      onChange={(_, data) => {
                        onChange(data?.value ?? null);
                      }}
                      isOptionEqualToValue={(option, value) => option.value === value.value}
                      value={YesNoOptions.find((o) => o.value === value) ?? null}
                      options={YesNoOptions}
                      renderInput={(params) => (
                        <TextField {...params} {...field} inputRef={ref} error={error} id={id} />
                      )}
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
              error={!!getValidation('What do you intend to do at the end of the loan term with the balloon payment?')}
              errorMessage={getValidation(
                'What do you intend to do at the end of the loan term with the balloon payment?'
              )}
              renderField={(error, id) => (
                <Controller
                  name={`whatDoYouIntendToDoAtTheEndOfTheLoanTermWithTheBalloonPayment`}
                  control={control}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      onChange={(_, data) => {
                        onChange(data ?? null);
                      }}
                      value={value}
                      options={Object.values(LendersIntegrationsPepperEnumApplicantNccpBalloonRepaymentIntent)}
                      renderInput={(params) => (
                        <TextField {...params} {...field} inputRef={ref} error={error} id={id} />
                      )}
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
                error={!!getValidation('Why are you looking at refinancing?')}
                errorMessage={getValidation('Why are you looking at refinancing?')}
                renderField={(error, id) => (
                  <Controller
                    name={`whyAreYouLookingAtRefinancing`}
                    control={control}
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        onChange={(_, data) => {
                          onChange(data ?? null);
                        }}
                        value={value}
                        options={Object.values(LendersIntegrationsPepperEnumApplicantNccpRefinancePurpose)}
                        renderInput={(params) => (
                          <TextField {...params} {...field} inputRef={ref} error={error} id={id} />
                        )}
                      />
                    )}
                  />
                )}
              />
            </Stack>
            <FieldWrapper
              fieldId={'whyAreYouLookingAtRefinancingOther'}
              label={'Please provide more details to support above answer.'}
              counter
              length={whyAreYouLookingAtRefinancingOtherValue.length}
              maxLength={1000}
              error={!!getValidation('Why are you looking at refinancing details')}
              errorMessage={getValidation('Why are you looking at refinancing details')}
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
          </Stack>
        )}

        {displayIsTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoanValue && (
          <Stack>
            <Typography variant="label">
              Is the applicant planning to retire before the completion of the loan?
            </Typography>
            <FieldWrapper
              fieldId="isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan"
              error={!!getValidation('Is the Applicant Planning to Retire')}
              errorMessage={getValidation('Is the Applicant Planning to Retire')}
              renderField={(error, id) => (
                <Controller
                  name={`isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoan`}
                  control={control}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      onChange={(_, data) => {
                        onChange(data?.value ?? null);
                      }}
                      isOptionEqualToValue={(option, value) => option.value === value.value}
                      value={YesNoOptions.find((o) => o.value === value) ?? null}
                      options={YesNoOptions}
                      renderInput={(params) => (
                        <TextField {...params} {...field} inputRef={ref} error={error} id={id} />
                      )}
                    />
                  )}
                />
              )}
            />
          </Stack>
        )}

        {displayIsTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoanValue &&
          !!isTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoanValue && (
            <Stack>
              <Typography variant="label">
                How would the applicant propose to repay the loan if he/she is 65 years old or more?
              </Typography>
              <FieldWrapper
                fieldId="howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore"
                error={!!getValidation('How is the Applicant Planning to Pay the Loan if Retiring')}
                errorMessage={getValidation('How is the Applicant Planning to Pay the Loan if Retiring')}
                renderField={(error, id) => (
                  <Controller
                    name={`howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMore`}
                    control={control}
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        onChange={(_, data) => {
                          onChange(data ?? null);
                        }}
                        value={value}
                        options={Object.values(LendersIntegrationsPepperEnumApplicantNccpLoanRepaymentMethod)}
                        renderInput={(params) => (
                          <TextField {...params} {...field} inputRef={ref} error={error} id={id} />
                        )}
                      />
                    )}
                  />
                )}
              />
              {displayIsTheApplicantPlanningToRetireBeforeTheCompletionOfTheLoanValue &&
                howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreValue ===
                  LendersIntegrationsPepperEnumApplicantNccpLoanRepaymentMethod.Other && (
                  <FieldWrapper
                    fieldId={'howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOther'}
                    label={''}
                    counter
                    length={howWouldTheApplicantProposeToRepayTheLoanIfTheyAre65YearsOldOrMoreOtherValue.length}
                    maxLength={1000}
                    error={!!getValidation('How is the Applicant Planning to Pay the Loan if Retiring Details')}
                    errorMessage={getValidation('How is the Applicant Planning to Pay the Loan if Retiring Details')}
                    renderField={(error, id) => (
                      <TextField
                        id={id}
                        multiline
                        error={error}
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
