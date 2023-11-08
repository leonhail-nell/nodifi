import { CurrencyField, FieldWrapper } from '@/components';
import { useApplication, useLenders, useSuggestedTarget } from '@/hooks';
import {
  EnumsDocumentsBrokerageAndOriginationInvoiceTarget,
  EnumsDocumentsBrokerageAndOriginationInvoiceType,
  TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceTarget,
  TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceType,
  TypeOfEnumsLenderSlug,
} from '@/types/enums';
import { Download, OpenInNew } from '@mui/icons-material';
import {
  Autocomplete,
  Box,
  Button,
  CircularProgress,
  Grid,
  Stack,
  TextField,
  ToggleButton,
  ToggleButtonGroup,
  Typography,
} from '@mui/material';
import { DatePicker } from '@mui/x-date-pickers';
import { ReactElement, useCallback, useEffect, useState } from 'react';
import {
  BrokerageAndOriginationFeeInvoiceProps,
  BrokerageAndOriginationInvoiceDownloadType,
} from './BrokerageAndOriginationFeeInvoice.types';

export const BrokerageAndOriginationFeeInvoice = ({
  applicationGuid,
  onClickPreview,
  onClickDownload,
}: BrokerageAndOriginationFeeInvoiceProps): ReactElement => {
  const [invoiceType, setInvoiceType] = useState<TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceType | null>(null);
  const [lender, setLender] = useState<App.Data.LenderData | null>(null);
  const [invoiceTo, setInvoiceTo] = useState<TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceTarget | null>(null);
  const [invoiceDate, setInvoiceDate] = useState(new Date());
  const [price, setPrice] = useState('');
  const [reference, setReference] = useState('');
  const [description, setDescription] = useState('');

  const { data: lenders, isSuccess: isLenderSuccess } = useLenders();
  const { data: application, isSuccess: isApplicationSuccess } = useApplication(applicationGuid);
  const {
    data: suggestedTarget,
    isSuccess: isSuggestedTargetSuccess,
    isPreviousData: isSuggestedTargetPreviousData,
  } = useSuggestedTarget(invoiceType, lender?.slug ?? null, applicationGuid);

  const handleInvoiceTypeChange = useCallback(
    (newInvoiceType: TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceType) => {
      const newPrice =
        newInvoiceType === EnumsDocumentsBrokerageAndOriginationInvoiceType.Brokerage
          ? application?.loan?.actualBrokerFee.value
          : application?.loan?.originationFee.value;

      setInvoiceType(newInvoiceType);
      setDescription(`${newInvoiceType} - ${application?.loan?.lenderReference ?? '{Lender Reference Number}'}`);
      setPrice(newPrice ?? '');
    },
    [application]
  );

  useEffect(() => {
    if (!invoiceType || !lender || isSuggestedTargetPreviousData || !isSuggestedTargetSuccess || invoiceTo) return;

    setInvoiceTo(suggestedTarget);
  }, [invoiceType, lender, suggestedTarget, invoiceTo, isSuggestedTargetPreviousData, isSuggestedTargetSuccess]);

  const handlePreviewAndDownload = useCallback(
    (type: BrokerageAndOriginationInvoiceDownloadType) => {
      if (!invoiceType || !lender || !invoiceTo) return;

      const payload = {
        invoiceType,
        lender: lender.slug as TypeOfEnumsLenderSlug,
        invoiceTo,
        invoiceDate,
        invoiceReference: reference,
        lineItemDescription: description,
        lineItemPrice: price,
      };

      type === 'Preview' && onClickPreview(payload);
      type === 'Download' && onClickDownload(payload);
    },
    [onClickPreview, onClickDownload, invoiceType, lender, invoiceTo, invoiceDate, reference, description, price]
  );

  if (!isLenderSuccess || !isApplicationSuccess) {
    return <CircularProgress />;
  }

  return (
    <Stack direction="column">
      <Grid container columnSpacing={2}>
        <Grid item sm={12}>
          <Typography marginBottom={3} variant="h2">
            Tax Invoice
          </Typography>
          <Typography marginBottom={2} variant="body1">
            Complete the fields below to generate a tax invoice document which can be used for brokerage or origination
            fees.
          </Typography>
          <Typography marginBottom={1} variant="h3">
            Setup
          </Typography>
        </Grid>

        <Grid item xs={12} sm={6}>
          <FieldWrapper fieldId="taxInvoiceInvoiceType" label="Invoice Type">
            <ToggleButtonGroup
              value={invoiceType}
              exclusive
              onChange={(_, newValue) => newValue && handleInvoiceTypeChange(newValue)}
            >
              <ToggleButton value="Brokerage" sx={{ flexGrow: 1 }}>
                Brokerage
              </ToggleButton>
              <ToggleButton value="Origination" sx={{ flexGrow: 1 }}>
                Origination
              </ToggleButton>
            </ToggleButtonGroup>
          </FieldWrapper>
        </Grid>

        <Grid item xs={12} sm={6}>
          <FieldWrapper fieldId="brokerageAndOriginationFeeInvoiceLender" label="Lender">
            <Autocomplete
              value={lender as App.Data.LenderData}
              disableClearable
              id="brokerageAndOriginationFeeInvoiceLender"
              onChange={(_, option) => setLender(option)}
              sx={{ width: '100%' }}
              options={lenders}
              getOptionLabel={(option) => option.name}
              renderInput={(params) => <TextField {...params} />}
            />
          </FieldWrapper>
        </Grid>

        <Grid item sm={12}>
          <Typography marginBottom={1} variant="h3">
            Invoice Details
          </Typography>
        </Grid>

        <Grid item xs={12} sm={6}>
          <FieldWrapper
            fieldId="brokerageAndOriginationFeeInvoiceInvoiceTo"
            label="Invoice To"
            helpText={
              isSuggestedTargetSuccess && invoiceType && lender
                ? `Suggested from setup: Invoice to ${suggestedTarget}.`
                : ''
            }
          >
            <Autocomplete
              value={invoiceTo as TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceTarget}
              disableClearable
              id="brokerageAndOriginationFeeInvoiceInvoiceTo"
              onChange={(_, option) => {
                setInvoiceTo(option);
              }}
              sx={{ width: '100%' }}
              options={Object.values(EnumsDocumentsBrokerageAndOriginationInvoiceTarget)}
              renderInput={(params) => <TextField {...params} />}
            />
          </FieldWrapper>
        </Grid>

        <Grid item xs={12} sm={3}>
          <FieldWrapper fieldId="brokerageAndOriginationFeeInvoiceDate" label="Invoice Date">
            <DatePicker
              slotProps={{
                textField: {
                  required: true,
                  id: 'brokerageAndOriginationFeeInvoiceDate',
                },
              }}
              value={invoiceDate}
              onChange={(newValue) => newValue && setInvoiceDate(newValue)}
            />
          </FieldWrapper>
        </Grid>

        <Grid item xs={12} sm={3}>
          <FieldWrapper
            fieldId="brokerageAndOriginationFeeInvoiceReference"
            label="Invoice Reference"
            helpText="A unique reference so this invoice can be reconciled in your accounting system."
          >
            <TextField
              id="brokerageAndOriginationFeeInvoiceReference"
              placeholder="#ABC-123"
              value={reference}
              onChange={(ev) => setReference(ev.target.value)}
            />
          </FieldWrapper>
        </Grid>

        <Grid item sm={12}>
          <Typography marginBottom={1} variant="h3">
            Item
          </Typography>
        </Grid>

        <Grid item xs={12} sm={9}>
          <FieldWrapper fieldId="brokerageAndOriginationFeeInvoiceDescription" label="Description">
            <TextField
              id="brokerageAndOriginationFeeInvoiceDescription"
              placeholder="{invoice_type} - {lender_reference}"
              value={description}
              onChange={(ev) => setDescription(ev.target.value)}
            />
          </FieldWrapper>
        </Grid>

        <Grid item xs={12} sm={3}>
          <FieldWrapper fieldId="brokerageAndOriginationFeeInvoicePrice" label="Price" helpText="Inclusive of GST">
            <CurrencyField
              id="brokerageAndOriginationFeeInvoicePrice"
              value={price}
              onChange={(ev) => setPrice(ev.target.value)}
            />
          </FieldWrapper>
        </Grid>

        <Grid item sm={12}>
          <Box
            sx={{
              marginTop: 2,
              marginBottom: 1,
              display: 'flex',
              justifyContent: 'end',
              alignItems: 'center',
            }}
          >
            <Stack direction="row" alignItems="center" spacing={1} useFlexGap>
              <Button
                size="small"
                startIcon={<OpenInNew />}
                color="primary"
                variant="outlined"
                onClick={() => handlePreviewAndDownload('Preview')}
              >
                Preview PDF
              </Button>
              <Button
                size="small"
                startIcon={<Download />}
                color="primary"
                variant={'contained'}
                onClick={() => handlePreviewAndDownload('Download')}
              >
                Download PDF
              </Button>
            </Stack>
          </Box>
        </Grid>
      </Grid>
    </Stack>
  );
};
