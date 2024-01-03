import {
  ApplicantSituationForm,
  ApplicantSituationFormCommercial,
  AssetInformationForm,
  FieldWrapper,
  LayoutGrid,
  LoanRequirementsForm,
  NavigationCard,
  PageContainer,
  PageTitle,
  QuoteCustomisationForm,
  TemplateDetailsForm,
} from '@/components';
import { BrokerageMethods, loanPurposeOptions } from '@/constants';
import { useCreateQuote, useEditQuote } from '@/hooks';
import { QuoteFormSchemaType, quoteFormSchema } from '@/pages';
import { transformQuoteForMutation } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { Add, Business, Person } from '@mui/icons-material';
import { LoadingButton } from '@mui/lab';
import { Autocomplete, Box, Stack, TextField, Typography } from '@mui/material';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export const EditQuoteTemplate = ({
  quoteTemplate,
  isNewTemplate = false,
}: {
  quoteTemplate?: QuoteFormSchemaType;
  isNewTemplate?: boolean;
}) => {
  const navigate = useNavigate();
  const createQuote = useCreateQuote();
  const editQuote = useEditQuote();
  const [loanPurpose, setLoanPurpose] = useState<'personal' | 'business'>('personal');
  const [isForBusiness, setIsForBusiness] = useState(false);
  const methods = useForm<QuoteFormSchemaType, QuoteFormSchemaType>({
    resolver: zodResolver(quoteFormSchema),
    defaultValues: {
      type: undefined,
      templateDetails: {
        name: '',
        description: '',
      },
      assetInformation: {
        assetType: undefined,
        assetSubtype: undefined,
        vendorType: undefined,
        assetCondition: undefined,
        vehicleKnown: undefined,
        nvic: undefined,
        yearOfManufacture: undefined,
      },
      loanRequirements: {
        purchasePrice: '',
        cashDeposit: '0',
        tradeInValue: '0',
        payoutAmount: '0',
        requiredLoanAmount: '',
        balloonMethod: '$',
        balloon: '0',
        preferredLoanTerm: undefined,
        paymentTerms: undefined,
      },
      applicantSituation: {
        dateOfBirth: undefined,
        employmentType: undefined,
        residentialStatus: undefined,
        hasInvestmentProperty: undefined,
        creditDefaults: undefined,
        bankruptcyClaimed: undefined,
        hasCreditScore: undefined,
        creditScore: '',
      },
      applicantSituationCommercial: {
        incomeVerificationMethod: undefined,
        abnRegisteredDate: undefined,
        gstRegistrationDate: undefined,
        employmentType: undefined,
        isGstRegistered: undefined,
        residentialStatus: undefined,
        hasInvestmentProperty: undefined,
        creditDefaults: undefined,
        bankruptcyClaimed: undefined,
        hasCreditScore: undefined,
        creditScore: '',
      },
      quoteCustomisation: {
        originationFee: '',
        customerRateReduction: '',
        preferredRate: '',
        brokerageMethod: BrokerageMethods.dollar,
        brokerageAmount: '',
      },
    },
    mode: 'onChange',
    values: quoteTemplate,
  });
  const { handleSubmit, getValues, setValue, resetField, trigger } = methods;

  const setFormLoanPurpose = useCallback(
    (isForBusiness: boolean) => {
      if (isForBusiness) {
        setValue('type', 'business');
        resetField('applicantSituationCommercial');
      } else {
        setValue('type', 'personal');
        resetField('applicantSituation');
      }

      setIsForBusiness(isForBusiness);
    },
    [setValue, resetField, setIsForBusiness]
  );

  useEffect(() => {
    if (quoteTemplate?.type === 'business') {
      setIsForBusiness(true);
      setLoanPurpose('business');
      return;
    }

    setLoanPurpose('personal');
    setIsForBusiness(false);
  }, [quoteTemplate]);

  const handleSave = async () => {
    isForBusiness ? setValue('type', 'business') : setValue('type', 'personal');
    trigger();
    handleSubmit(saveTemplate, (errors) => console.log(errors))();
  };

  const saveTemplate = async (data: QuoteFormSchemaType) => {
    let id;

    if (isNewTemplate) {
      const response = await createQuote.mutateAsync(transformQuoteForMutation(data, true));
      id = response.id;
    } else {
      const response = await editQuote.mutateAsync(transformQuoteForMutation(data, true));
      id = response.id;
    }

    navigate(`/quotes/${id}`);
  };

  const ApplicantSituation = useMemo(() => {
    return isForBusiness ? ApplicantSituationFormCommercial : ApplicantSituationForm;
  }, [isForBusiness]);

  return (
    <PageContainer halfWidth>
      <Stack direction="row" justifyContent="space-between" alignItems="start" flexWrap={{ xs: 'wrap', sm: 'nowrap' }}>
        <PageTitle title="Edit Template" />

        <NavigationCard
          title={getValues('templateDetails.name') || 'Template Name'}
          description={getValues('templateDetails.description') || 'Template Description'}
          sx={{ minWidth: 280, maxWidth: 400, pointerEvents: 'none' }}
          icon={isForBusiness ? Business : Person}
          noWrapText
        />
      </Stack>

      <FormProvider {...methods}>
        <Stack spacing={4}>
          <Stack spacing={2}>
            <Typography variant="h3">Template Details</Typography>

            <LayoutGrid columnSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
              <FieldWrapper
                fieldId="loanPurpose"
                label="Loan Purpose"
                renderField={() => (
                  <Autocomplete
                    id="loanPurpose"
                    disableClearable
                    disabled={!!quoteTemplate}
                    onChange={(_, data) => {
                      setFormLoanPurpose(data.value === 'business');
                      setLoanPurpose(data.value);
                    }}
                    value={loanPurposeOptions.find((o) => o.value === loanPurpose)}
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    options={loanPurposeOptions}
                    renderInput={(params) => <TextField {...params} variant="outlined" />}
                  />
                )}
              ></FieldWrapper>

              <Box />
            </LayoutGrid>

            <TemplateDetailsForm />
          </Stack>

          <Stack spacing={2}>
            <Typography variant="h3">Asset Information</Typography>

            <AssetInformationForm />
          </Stack>

          <Stack spacing={2}>
            <Typography variant="h3">Loan Requirements</Typography>

            <LoanRequirementsForm />
          </Stack>

          <Stack spacing={2}>
            <Typography variant="h3">Applicant Situation</Typography>

            <ApplicantSituation />
          </Stack>

          <Stack spacing={2}>
            <Typography variant="h3">Quote Customisation</Typography>

            <QuoteCustomisationForm />
          </Stack>

          <Stack direction="row" justifyContent="flex-end" mb={2}>
            <LoadingButton
              loading={createQuote.isLoading}
              loadingPosition="start"
              startIcon={<Add />}
              variant="contained"
              onClick={handleSave}
              sx={{ flowDirection: 'row-reverse' }}
            >
              Save Template
            </LoadingButton>
          </Stack>
        </Stack>
      </FormProvider>
    </PageContainer>
  );
};
