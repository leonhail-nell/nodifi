import ContentCopyOutlined from '@mui/icons-material/ContentCopyOutlined';
import Edit from '@mui/icons-material/Edit';
import InfoOutlined from '@mui/icons-material/InfoOutlined';
import SaveAsOutlined from '@mui/icons-material/SaveAsOutlined';
import SaveOutlined from '@mui/icons-material/SaveOutlined';
import { Box, Button, Stack, Typography, debounce } from '@mui/material';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { EventType, useFormContext } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';
import { Modal } from '../../../constants';
import { useModal } from '../../../hooks';
import { QuoteFormSchemaType } from '../../../schemas';
import { NavigationBack } from '../../common/Navigation/NavigationBack.component';
import { PageHeader } from '../../common/Page/PageHeader.component';
import { PageTitle, PageTitleProps } from '../../common/Page/PageTitle.component';
import { ApplicantSituationCard } from './ApplicantSituationCard.component';
import { ApplicantSituationCardCommercial } from './ApplicantSituationCardCommercial.component';
import { AssetDetailsCard } from './AssetDetailsCard.component';
import { BasicTermsAndFeesDrawer } from './Drawers/BasicTermsAndFeesDrawer.component';
import { EditApplicantSituationDrawer } from './Drawers/EditApplicantSituationDrawer.component';
import { EditAssetInformationDrawer } from './Drawers/EditAssetInformationDrawer.component';
import { EditLoanRequirementsDrawer } from './Drawers/EditLoanRequirementsDrawer.component';
import { GenerateQuotePdfDrawer, GenerateQuotePdfDrawerProps } from './Drawers/GenerateQuotePdf.component';
import { SaveAsQuoteDrawerProps } from './Drawers/LenderKnowledgeDrawer.component';
import { SaveAsQuoteDrawer, SaveQuoteDrawerProps } from './Drawers/SaveAsQuoteDrawer.component';
import { SaveQuoteDrawer } from './Drawers/SaveQuoteDrawer.component';
import { LoanRequirementsCard } from './LoanRequirementsCard.component';
import { QuoteResultsQuoteCustomisation } from './QuoteResultsQuoteCustomisation.component';
import { QuoteResultsTable, QuoteResultsTableData } from './QuoteResultsTable.component';

interface QuoteResultsProps {
  saveQuoteDrawerProps: Pick<SaveQuoteDrawerProps, 'onSave'>;
  saveAsQuoteDrawerProps: Pick<SaveAsQuoteDrawerProps, 'onSave'>;
  generateQuotePdfDrawerProps: Pick<GenerateQuotePdfDrawerProps, 'onSave'>;
  quote?: QuoteFormSchemaType;
  results?: App.Data.Quotes.ResultData[];
  isLoading?: boolean;
  isForBusiness?: boolean;
  isSaved?: boolean;
  isWizard?: boolean;
  isApplicationQuote?: boolean;
  onChange: (quote: QuoteFormSchemaType) => void;
  onClickResult?: (row: QuoteResultsTableData) => void;
  onClickRowIcon?: (row: QuoteResultsTableData) => void;
}

export const QuoteResults = ({
  quote,
  saveQuoteDrawerProps,
  saveAsQuoteDrawerProps,
  generateQuotePdfDrawerProps,
  results,
  onChange,
  onClickResult,
  onClickRowIcon,
  isLoading = false,
  isApplicationQuote = false,
}: QuoteResultsProps) => {
  const methods = useFormContext<QuoteFormSchemaType>();
  const {
    formState: { isDirty },
    watch,
    handleSubmit,
    getValues,
  } = methods;
  const [clickedLender, setClickedLender] = useState<(QuoteResultsTableData & { paymentTerms?: string }) | undefined>();
  const [openEditAssetInformation, closeEditAssetInformation] = useModal(Modal.QuoteResultsEditAssetInformation);
  const [openEditLoanRequirements, closeEditLoanRequirements] = useModal(Modal.QuoteResultsEditLoanRequirements);
  const [openEditApplicantSituation, closeEditApplicantSituation] = useModal(Modal.QuoteResultsEditApplicantSituation);
  const [openBasicTerms] = useModal(Modal.QuoteResultsBasicTerms);
  const [openSaveQuote] = useModal(Modal.QuoteResultsSaveQuote);
  const [openSaveAsQuote] = useModal(Modal.QuoteResultsSaveAsQuote);
  const [openGenerateQuotePdf] = useModal(Modal.QuoteResultsGenerateQuotePdf);
  const navigate = useNavigate();

  const debouncedHandleSubmit = useMemo(
    () =>
      debounce(() => {
        handleSubmit(onChange, (errors) => console.error('Form errors: ', errors))();
      }, 600),
    [handleSubmit, onChange]
  );

  useEffect(() => {
    const subscription = watch((_value, { name, type }) => {
      const shouldSubmit =
        (name === 'quoteCustomisation.originationFee' ||
          name === 'quoteCustomisation.customerRateReduction' ||
          name === 'quoteCustomisation.preferredRate' ||
          name === 'quoteCustomisation.brokerageAmount') &&
        type === ('change' as EventType);

      if (shouldSubmit) {
        debouncedHandleSubmit();
      }
    });
    return () => subscription.unsubscribe();
  }, [watch, debouncedHandleSubmit, isDirty]);

  const isBusinessQuote = quote?.type === 'business';

  const pageActions = useMemo(() => {
    const actions: PageTitleProps['actions'] = [
      {
        label: 'PDF',
        icon: ContentCopyOutlined,
        variant: 'light',
        onClick: () => openGenerateQuotePdf(),
      },
    ];

    if (!quote?.template) {
      actions.push({
        label: 'Save',
        icon: SaveOutlined,
        variant: 'light',
        onClick: () => openSaveQuote(),
      });
    }

    if (quote?.id) {
      actions.push({
        label: 'Save As',
        icon: SaveAsOutlined,
        onClick: () => openSaveAsQuote(),
        variant: 'light',
      });
    }

    return actions;
  }, [quote?.template, quote?.id, openGenerateQuotePdf, openSaveQuote, openSaveAsQuote]);

  const onDrawerChange = useCallback(
    (quote: QuoteFormSchemaType) => {
      handleSubmit(
        () => {
          onChange(quote);
          closeEditAssetInformation();
          closeEditLoanRequirements();
          closeEditApplicantSituation();
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    },
    [onChange, handleSubmit, closeEditApplicantSituation, closeEditLoanRequirements, closeEditAssetInformation]
  );

  return (
    <>
      <EditAssetInformationDrawer onSave={onDrawerChange} />
      <EditLoanRequirementsDrawer onSave={onDrawerChange} />
      <EditApplicantSituationDrawer onSave={onDrawerChange} isForBusiness={isBusinessQuote} />
      <BasicTermsAndFeesDrawer lender={clickedLender} />
      <SaveQuoteDrawer onSave={saveQuoteDrawerProps.onSave} />
      <SaveAsQuoteDrawer onSave={saveAsQuoteDrawerProps.onSave} />
      <GenerateQuotePdfDrawer
        id={quote?.id}
        name={quote?.templateDetails?.name || ''}
        isSaved={!!quote?.id}
        results={results}
        {...generateQuotePdfDrawerProps}
      />

      {!isApplicationQuote && (
        <PageHeader>
          <NavigationBack label="Quotes" buttonProps={{ onClick: () => navigate(`../`) }} />
          <PageTitle
            title="Quote Estimate"
            subtitle={quote?.id ? quote?.templateDetails.name || ' ' : ' '}
            actions={pageActions}
          />
        </PageHeader>
      )}

      <Stack
        direction={{
          xs: 'column-reverse',
          sm: 'row',
        }}
        marginBottom={4}
        spacing={{
          xs: 4,
          xl: 0,
        }}
      >
        <Box paddingRight={2} minWidth={300}>
          <Typography variant={'h4'} marginBottom={2}>
            Quote Customisation
          </Typography>
          <Box marginBottom={2}>
            <QuoteResultsQuoteCustomisation isLoading={isLoading} />
          </Box>
          <Stack marginRight={3} spacing={3} marginBottom={3}>
            <Box>
              <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'} marginBottom={2}>
                <Typography variant={'h4'}>Asset Details</Typography>
                <Button startIcon={<Edit />} onClick={() => openEditAssetInformation()}>
                  Edit
                </Button>
              </Stack>
              <AssetDetailsCard
                assetType={quote?.assetInformation.assetType}
                assetSubType={quote?.assetInformation.assetSubtype}
                electricVehicle={quote?.assetInformation.electricVehicle}
                vendorType={quote?.assetInformation.vendorType}
                assetCondition={quote?.assetInformation.assetCondition}
                assetYear={quote?.assetInformation.yearOfManufacture}
                nvic={quote?.assetInformation.assetNvic}
              />
            </Box>
            <Box>
              <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'} marginBottom={2}>
                <Typography variant={'h4'}>Loan Requirement Details</Typography>
                <Button startIcon={<Edit />} onClick={() => openEditLoanRequirements()}>
                  Edit
                </Button>
              </Stack>
              <LoanRequirementsCard
                purchasePrice={quote?.loanRequirements.purchasePrice}
                requiredLoanAmount={quote?.loanRequirements.requiredLoanAmount}
                preferredLoanTerm={quote?.loanRequirements.preferredLoanTerm}
              />
            </Box>
            <Box>
              <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'} marginBottom={2}>
                <Typography variant={'h4'}>Applicant Situation</Typography>
                <Button startIcon={<Edit />} onClick={() => openEditApplicantSituation()}>
                  Edit
                </Button>
              </Stack>
              {isBusinessQuote ? (
                <ApplicantSituationCardCommercial
                  verificationMethod={quote?.applicantSituationCommercial.incomeVerificationMethod}
                  gstRegistration={quote?.applicantSituationCommercial.gstRegistrationDate}
                  businessType={quote?.applicantSituationCommercial.employmentType}
                  assetBacked={quote?.applicantSituationCommercial.hasInvestmentProperty ? 'Yes' : 'No'}
                  creditDefaults={quote?.applicantSituationCommercial.creditDefaults}
                  previouslyBankrupt={quote?.applicantSituationCommercial.bankruptcyClaimed}
                  creditScore={quote?.applicantSituationCommercial.creditScore}
                />
              ) : (
                <ApplicantSituationCard
                  dateOfBirth={quote?.applicantSituation.dateOfBirth}
                  residentialStatus={quote?.applicantSituation.residentialStatus}
                  creditHistory={quote?.applicantSituation?.creditDefaults}
                  previouslyBankrupt={quote?.applicantSituation?.bankruptcyClaimed}
                  creditScore={quote?.applicantSituation.creditScore}
                />
              )}
            </Box>
          </Stack>
          <Stack direction="row" alignItems="start" spacing={2}>
            <InfoOutlined />
            <Typography variant={'subtitle2'}>
              Reminder: If referring a deal to LMG Asset Finance Referral Hub as either a Tick n Flick or Hybrid Full
              Application, this quote tool and subsequent results are not to be used, should it entail providing
              financial advice to a customer. If financial advice is given, the deal will need to be processed as a
              co-pilot Full Application (commercial), or lodged directly to a lender (consumer).
            </Typography>
          </Stack>
        </Box>
        <Box>
          <Typography variant={'h4'} marginBottom={2}>
            Results
          </Typography>
          <QuoteResultsTable
            isApplicationQuote={isApplicationQuote}
            results={results}
            loading={isLoading}
            onClickRow={(row) => {
              setClickedLender({
                ...row,
                paymentTerms: getValues('loanRequirements.paymentTerms'),
              });

              if (!isApplicationQuote) {
                openBasicTerms();
              }

              onClickResult?.(row);
            }}
            onClickRowIcon={onClickRowIcon}
          />
        </Box>
      </Stack>
    </>
  );
};
