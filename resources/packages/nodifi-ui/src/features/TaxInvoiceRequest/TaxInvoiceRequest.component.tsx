import { AccessibleUsersInput, FieldWrapper, TaxInvoiceRequestCopy } from '@/components';
import { useCopy, useCurrentUser, useCustomer, useLenders } from '@/hooks';
import { ContentCopy } from '@mui/icons-material';
import { Autocomplete, Box, Button, Grid, Stack, TextField, Typography } from '@mui/material';
import { ReactElement, useCallback, useMemo, useRef, useState } from 'react';
import {
  TaxInvoiceRequestInvoiceTo,
  TaxInvoiceRequestProps,
  TypeOfTaxInvoiceRequestInvoiceTo,
} from './TaxInvoiceRequest.types';

export const TaxInvoiceRequest = ({ applicationGuid }: TaxInvoiceRequestProps): ReactElement => {
  const { data: customer } = useCustomer(applicationGuid);
  const { data, isSuccess: isUserSuccess } = useCurrentUser();
  const { data: lenders, isSuccess: isLenderSuccess } = useLenders();
  const [replyTo, setReplyTo] = useState<App.Data.UserListData | null>(data?.user ?? null);
  const [invoiceTo, setInvoiceTo] = useState<TypeOfTaxInvoiceRequestInvoiceTo>(TaxInvoiceRequestInvoiceTo.Customer);
  const [lender, setLender] = useState('');
  const copyContent = useRef<HTMLElement>();
  const { copy, isCopied } = useCopy(copyContent);

  const lenderOptions = useMemo(() => lenders?.map((l) => ({ label: l.name, value: l.slug })) ?? [], [lenders]);

  const getSelectedLender = useCallback((lender: string) => lenders?.find((l) => l.slug === lender), [lenders]);

  if (isUserSuccess && !replyTo) {
    setReplyTo(data.user);
  }

  if (isLenderSuccess && !lender && lenders?.length) {
    setLender(lenders[0]?.slug ?? '');
  }

  return (
    <Stack direction="column">
      <Grid container columnSpacing={2}>
        <Grid item sm={12}>
          <Typography marginBottom={3} variant="h2">
            Tax Invoice Request
          </Typography>
          <Typography marginBottom={2} variant="body1">
            Configure the tax invoice request then copy the content into an email to the dealer.
          </Typography>

          <Typography marginBottom={1} variant="h3">
            Setup
          </Typography>
        </Grid>
        <Grid item xs={12} sm={6}>
          <FieldWrapper
            fieldId="taxInvoiceRequestAccessibleUserId"
            label="User"
            renderField={() => (
              <AccessibleUsersInput
                id="taxInvoiceRequestAccessibleUserId"
                disableClearable
                value={replyTo}
                onChange={(_, option) => setReplyTo(option)}
                fullWidth
              />
            )}
          />
        </Grid>
        <Grid item xs={12} sm={6}></Grid>
        <Grid item xs={12} sm={6}>
          <Typography marginBottom={1} variant="h4">
            Invoice To
          </Typography>
          <FieldWrapper
            fieldId="taxInvoiceRequestInvoiceToType"
            label="Type"
            renderField={() => (
              <Autocomplete
                defaultValue={TaxInvoiceRequestInvoiceTo.Customer}
                disableClearable
                id="taxInvoiceRequestInvoiceToType"
                onChange={(_, option) => setInvoiceTo(option)}
                options={Object.values(TaxInvoiceRequestInvoiceTo)}
                fullWidth
                renderInput={(params) => <TextField {...params} />}
              />
            )}
          />
          {invoiceTo === TaxInvoiceRequestInvoiceTo.Lender && (
            <FieldWrapper
              fieldId="taxInvoiceRequestInvoiceToLender"
              label="Lender"
              renderField={() => (
                <Autocomplete
                  defaultValue={lenderOptions[0]}
                  disableClearable
                  id="taxInvoiceRequestInvoiceToLender"
                  onChange={(_, option) => setLender(option.value)}
                  sx={{ width: '100%' }}
                  options={lenderOptions}
                  renderInput={(params) => <TextField {...params} />}
                />
              )}
            />
          )}
          {invoiceTo === TaxInvoiceRequestInvoiceTo.Customer && (
            <FieldWrapper
              fieldId="taxInvoiceRequestInvoiceToAddress"
              label="Address"
              renderField={() => (
                <TextField
                  id="taxInvoiceRequestInvoiceToAddress"
                  variant="outlined"
                  disabled
                  value={customer?.address?.full ?? 'No customer for this application.'}
                />
              )}
            />
          )}
        </Grid>
        <Grid item sm={6}>
          <Typography marginBottom={1} variant="h4">
            Delivery To
          </Typography>
          <Box>
            <FieldWrapper
              fieldId="taxInvoiceRequestDeliveryToType"
              label="Type"
              renderField={() => (
                <TextField
                  id="taxInvoiceRequestDeliveryToType"
                  variant="outlined"
                  disabled
                  value={TaxInvoiceRequestInvoiceTo.Customer}
                />
              )}
            ></FieldWrapper>
            <FieldWrapper
              fieldId="taxInvoiceRequestDeliveryToAddress"
              label="Address"
              renderField={() => (
                <TextField
                  id="taxInvoiceRequestDeliveryToAddress"
                  variant="outlined"
                  disabled
                  value={customer?.address?.full ?? 'No customer for this application.'}
                />
              )}
            />
          </Box>
        </Grid>
        <Grid item sm={12}>
          <Box
            sx={{
              marginTop: 2,
              marginBottom: 1,
              display: 'flex',
              justifyContent: 'space-between',
              alignItems: 'center',
            }}
          >
            <Typography variant="h3">Preview</Typography>
            <Stack direction="row" alignItems="center" spacing={1} useFlexGap>
              {isCopied && <Box>Copied!</Box>}
              <Button size="small" startIcon={<ContentCopy />} color="primary" onClick={copy} variant={'contained'}>
                Copy to Clipboard
              </Button>
            </Stack>
          </Box>
        </Grid>
      </Grid>
      <Box ref={copyContent}>
        {replyTo && lender && (
          <TaxInvoiceRequestCopy
            invoiceTo={invoiceTo}
            replyTo={replyTo}
            customer={customer}
            lender={getSelectedLender(lender)}
          />
        )}
      </Box>
    </Stack>
  );
};
