import { zodResolver } from '@hookform/resolvers/zod';
import Business from '@mui/icons-material/Business';
import DeleteOutline from '@mui/icons-material/DeleteOutline';
import Person from '@mui/icons-material/Person';
import { Autocomplete, Box, Button, Stack, TextField, Typography } from '@mui/material';
import { EnumsApplicationsProductType, EnumsFinancialMethod, TypeOfEnumsApplicationsProductType } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useNavigate } from 'react-router';
import { BrokerageMethods, loanPurposeOptions, Modal } from '../../constants';
import { useCreateQuote, useDeleteQuote, useEditQuote, useModal } from '../../hooks';
import { quoteFormSchema, QuoteFormSchemaType } from '../../schemas';
import { transformQuoteForMutation } from '../../utils';
import { NavigationCard } from '../Cards/NavigationCard.component';
import { DeleteDialog } from '../common/DeleteDialog.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { NavigationBack } from '../common/Navigation/NavigationBack.component';
import { PageContainer } from '../common/Page/PageContainer.component';
import { PageHeader } from '../common/Page/PageHeader.component';
import { PageTitle } from '../common/Page/PageTitle.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { ApplicantSituationForm } from './ApplicantSituationForm.component';
import { ApplicantSituationFormCommercial } from './ApplicantSituationFormCommercial.component';
import { AssetInformationForm } from './AssetInformationForm.component';
import { LoanRequirementsForm } from './LoanRequirementsForm.component';
import { QuoteCustomisationForm } from './QuoteCustomisationForm.component';
import { TemplateDetailsForm } from './TemplateDetailsForm.component';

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
  const deleteQuote = useDeleteQuote();
  const [setOpen, setClose, isOpen] = useModal(Modal.QuoteDeleteDialog);
  const [loanPurpose, setLoanPurpose] = useState<TypeOfEnumsApplicationsProductType>(
    EnumsApplicationsProductType.ConsumerLoan
  );
  const methods = useForm<QuoteFormSchemaType, QuoteFormSchemaType>({
    resolver: zodResolver(quoteFormSchema),
    defaultValues: {
      type: isNewTemplate ? EnumsApplicationsProductType.ConsumerLoan : undefined,
      templateDetails: {
        name: '',
        description: '',
      },
      assetInformation: {
        assetType: undefined,
        assetSubtype: undefined,
        electricVehicle: undefined,
        vendorType: undefined,
        assetCondition: undefined,
        vehicleKnown: undefined,
        assetNvic: undefined,
        yearOfManufacture: undefined,
      },
      loanRequirements: {
        purchasePrice: '',
        cashDeposit: '0',
        tradeInValue: '0',
        payoutAmount: '0',
        requiredLoanAmount: '',
        balloon: {
          amount: '',
          method: EnumsFinancialMethod.Dollar,
          percentage: '',
        },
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
  const { control, handleSubmit, getValues, setValue, resetField, register } = methods;
  const type = useWatch({
    control,
    name: 'type',
  });

  const setFormLoanPurpose = useCallback(
    (isForBusiness: boolean) => {
      if (isForBusiness) {
        setValue('type', EnumsApplicationsProductType.ChattelMortgageSSA);
        resetField('applicantSituationCommercial');
      } else {
        setValue('type', EnumsApplicationsProductType.ConsumerLoan);
        resetField('applicantSituation');
      }
    },
    [setValue, resetField]
  );

  const isForBusiness = useMemo(() => type === EnumsApplicationsProductType.ChattelMortgageSSA, [type]);

  const handleSave = async () => {
    handleSubmit(saveTemplate, (errors) => console.error('Form errors: ', errors))();
  };

  const handleDelete = useCallback(async () => {
    deleteQuote.mutateAsync(quoteTemplate?.id);
    navigate(`/quotes`);
  }, [quoteTemplate, deleteQuote, navigate]);

  const saveTemplate = async (data: QuoteFormSchemaType) => {
    if (isNewTemplate) {
      await createQuote.mutateAsync(transformQuoteForMutation(data, true));
    } else {
      await editQuote.mutateAsync(transformQuoteForMutation(data, true));
    }

    navigate(`/quotes/create`);
  };

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle startAdornment={<NavigationBack to={'/quotes/create'} />} title={'Edit Template'} />
      </PageHeader>

      <Stack mb={4} flexWrap={{ xs: 'wrap', sm: 'nowrap' }}>
        <NavigationCard
          title={getValues('templateDetails.name') || 'Template Name'}
          description={getValues('templateDetails.description') || 'Template Description'}
          sx={{ minWidth: 280, maxWidth: 300, pointerEvents: 'none' }}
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
                      setFormLoanPurpose(data.value === EnumsApplicationsProductType.ChattelMortgageSSA);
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

            <AssetInformationForm
              control={control}
              setValue={setValue}
              register={register}
              resetField={resetField}
              getValues={getValues}
            />
          </Stack>

          <Stack spacing={2}>
            <Typography variant="h3">Loan Requirements</Typography>

            <LoanRequirementsForm control={control} setValue={setValue} isCommercial={isForBusiness} />
          </Stack>

          <Stack spacing={2}>
            <Typography variant="h3">Applicant Situation</Typography>

            {isForBusiness ? (
              <ApplicantSituationFormCommercial control={control} setValue={setValue} />
            ) : (
              <ApplicantSituationForm control={control} setValue={setValue} />
            )}
          </Stack>

          <Stack spacing={2}>
            <Typography variant="h3">Quote Customisation</Typography>

            <QuoteCustomisationForm />
          </Stack>

          <Stack
            direction="row"
            alignItems="flex-end"
            justifyContent={isNewTemplate ? 'flex-end' : 'space-between'}
            mb={2}
          >
            {!isNewTemplate && (
              <Button
                loading={deleteQuote.isPending}
                color={'error'}
                startIcon={<DeleteOutline />}
                variant={'text'}
                onClick={setOpen}
                sx={{ flowDirection: 'row-reverse' }}
              >
                Delete Template
              </Button>
            )}

            <Button
              loading={createQuote.isPending || editQuote.isPending}
              variant={'contained'}
              onClick={handleSave}
              sx={{ flowDirection: 'row-reverse' }}
            >
              Save Template
            </Button>
          </Stack>
        </Stack>
      </FormProvider>

      <DeleteDialog title={'Confirmation'} onCancel={setClose} onClose={setClose} onDelete={handleDelete} open={isOpen}>
        <Stack spacing={4}>
          <Typography>Are you sure you want to delete the template?</Typography>
        </Stack>
      </DeleteDialog>
    </PageContainer>
  );
};
