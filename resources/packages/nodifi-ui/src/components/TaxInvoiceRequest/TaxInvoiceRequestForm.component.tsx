import { Autocomplete, Stack, TextField, Typography } from '@mui/material';
import { TaxInvoiceRequestInvoiceTo, TypeOfTaxInvoiceRequestInvoiceTo } from '../../types';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { AccessibleUsersField } from '../Forms/AccessibleUsersField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

type TaxInvoiceRequestFormProps = {
  setReplyTo: (data: App.Data.UserListData | null) => void;
  replyTo: App.Data.UserListData | null;
  setInvoiceTo: (data: TypeOfTaxInvoiceRequestInvoiceTo) => void;
  invoiceTo: TypeOfTaxInvoiceRequestInvoiceTo;
  setLender: (data: App.Data.LenderData) => void;
  lender?: App.Data.LenderData;
  lenders?: App.Data.LenderData[];
  customer?: App.Data.Document.CustomerData;
};

export const TaxInvoiceRequestForm = ({
  setReplyTo,
  replyTo,
  setInvoiceTo,
  invoiceTo,
  setLender,
  lender,
  lenders = [],
  customer,
}: TaxInvoiceRequestFormProps) => {
  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Setup</Typography>
      <LayoutGrid container columnSpacing={2} breakPoints={{ xs: 12, md: 6 }}>
        <FieldWrapper
          fieldId="taxInvoiceRequestAccessibleUserId"
          label="User"
          renderField={(error) => (
            <AccessibleUsersField
              id="taxInvoiceRequestAccessibleUserId"
              disableClearable
              value={replyTo?.id || ''}
              defaultSelectedUser={replyTo || null}
              onChange={(_, option) => setReplyTo(option)}
              fullWidth
              renderInput={(params) => <TextField {...params} error={!!error} />}
            />
          )}
        />
      </LayoutGrid>
      <LayoutGrid container columnSpacing={2} breakPoints={{ xs: 12, md: 6 }}>
        <Stack spacing={1}>
          <Typography variant={'h4'}>Invoice To</Typography>
          <FieldWrapper
            fieldId="taxInvoiceRequestInvoiceToType"
            label="Type"
            renderField={() => (
              <Autocomplete
                id="taxInvoiceRequestInvoiceToType"
                disableClearable
                value={invoiceTo}
                onChange={(_, option) => setInvoiceTo(option)}
                getOptionLabel={(option) => option}
                options={Object.values(TaxInvoiceRequestInvoiceTo)}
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
                  id="taxInvoiceRequestInvoiceToLender"
                  disableClearable
                  value={lender}
                  options={lenders}
                  getOptionLabel={(lender) => lender.name}
                  onChange={(_, option) => setLender(option)}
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
        </Stack>
        <Stack spacing={1}>
          <Typography variant={'h4'}>Delivery To</Typography>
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
          />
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
        </Stack>
      </LayoutGrid>
    </Stack>
  );
};
