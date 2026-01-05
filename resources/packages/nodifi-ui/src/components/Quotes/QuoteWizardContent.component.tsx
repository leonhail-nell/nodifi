import { Box, Button, Stack, Typography } from '@mui/material';
import { useMemo } from 'react';
import { Control, UseFormGetValues, UseFormRegister, UseFormResetField, UseFormSetValue } from 'react-hook-form';
import { useNavigate } from 'react-router';
import { UseStepperReturn } from '../../hooks/useStepper';
import { QuoteFormSchemaType } from '../../schemas';
import { QuoteWizardStepper, QuoteWizardSteps } from '../../types';
import { NavigationBack } from '../common/Navigation/NavigationBack.component';
import { PageHeader } from '../common/Page/PageHeader.component';
import { PageTitle } from '../common/Page/PageTitle.component';
import { Steps } from '../common/Steps.component';
import { ApplicantSituationForm } from './ApplicantSituationForm.component';
import { ApplicantSituationFormCommercial } from './ApplicantSituationFormCommercial.component';
import { AssetInformationForm } from './AssetInformationForm.component';
import { LoanPurposeStep } from './LoanPurposeStep.component';
import { LoanRequirementsForm } from './LoanRequirementsForm.component';
import { QuoteCustomisationForm } from './QuoteCustomisationForm.component';

interface QuoteWizardContentProps {
  control: Control<QuoteFormSchemaType>;
  getValues: UseFormGetValues<QuoteFormSchemaType>;
  register: UseFormRegister<QuoteFormSchemaType>;
  resetField: UseFormResetField<QuoteFormSchemaType>;
  setValue: UseFormSetValue<QuoteFormSchemaType>;
  stepper: UseStepperReturn<QuoteWizardStepper>;
  onNext: () => void;
  onBack: () => void;
  onClickConsumer: () => void;
  onClickBusiness: () => void;
  isForBusiness: boolean;
}

export const QuoteWizardContent = ({
  control,
  getValues,
  register,
  resetField,
  setValue,
  stepper,
  onNext,
  onBack,
  onClickBusiness,
  onClickConsumer,
  isForBusiness,
}: QuoteWizardContentProps) => {
  const navigate = useNavigate();
  const ApplicantSituationStep = useMemo(() => {
    return !isForBusiness ? ApplicantSituationForm : ApplicantSituationFormCommercial;
  }, [isForBusiness]);

  return (
    <Stack height="100%">
      <Stack flex={1}>
        <PageHeader>
          <PageTitle
            startAdornment={<NavigationBack label="Quotes" buttonProps={{ onClick: () => navigate(`../`) }} />}
            title="Lender Comparison Wizard"
          />

          <Stack direction="row" justifyContent="space-between" alignItems="center">
            <Typography variant={'h3'} sx={{ color: (theme) => theme.palette.text.secondary }}>
              {stepper.current.name}
            </Typography>
            <Box width={220}>
              <Steps steps={5} index={stepper.index} />
            </Box>
          </Stack>
          <Typography mt={2} variant={'body1'}>
            {stepper.current.description}
          </Typography>
        </PageHeader>

        <Stack spacing={4}>
          {stepper.isCurrent(QuoteWizardSteps.loanPurpose) && (
            <LoanPurposeStep onClickConsumer={onClickConsumer} onClickBusiness={onClickBusiness} />
          )}

          {stepper.isCurrent(QuoteWizardSteps.assetInformation) && (
            <AssetInformationForm
              control={control}
              resetField={resetField}
              getValues={getValues}
              register={register}
              setValue={setValue}
            />
          )}

          {stepper.isCurrent(QuoteWizardSteps.loanRequirements) && (
            <LoanRequirementsForm isCommercial={isForBusiness} control={control} setValue={setValue} />
          )}

          {stepper.isCurrent(QuoteWizardSteps.applicantSituation) && (
            <ApplicantSituationStep control={control} setValue={setValue} />
          )}

          {stepper.isCurrent(QuoteWizardSteps.quoteCustomisation) && <QuoteCustomisationForm />}
        </Stack>
      </Stack>

      {!stepper.isCurrent(QuoteWizardSteps.loanPurpose) && (
        <Stack
          sx={{
            borderTop: 1,
            borderColor: 'divider',
          }}
          mt={2}
          pt={2}
          display="flex"
          direction="row"
          justifyContent="space-between"
        >
          <Button tabIndex={-1} onClick={onBack} variant={'light'}>
            Back
          </Button>
          <Button onClick={onNext} variant={'contained'}>
            Next
          </Button>
        </Stack>
      )}
    </Stack>
  );
};
