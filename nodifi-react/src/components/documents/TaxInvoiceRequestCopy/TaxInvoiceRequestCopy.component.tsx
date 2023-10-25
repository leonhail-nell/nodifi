import { TaxInvoiceRequestInvoiceTo } from '@/features';
import { Card, CardContent, List, ListItem, Typography } from '@mui/material';
import { TaxInvoiceRequestCopyProps } from './TaxInvoiceRequestCopy.types';

export const TaxInvoiceRequestCopy = ({ replyTo, customer, lender, invoiceTo }: TaxInvoiceRequestCopyProps) => {
  return (
    <Card>
      <CardContent>
        <Typography marginBottom={2} variant="body1">
          Prior to payment being completed please supply a copy of the tax invoice to{' '}
          <a href={`mailto:${replyTo?.email}`}>{replyTo?.email}</a>.
        </Typography>
        <Typography marginBottom={5} variant="body1">
          To ensure payment can proceed please ensure all of the below details are included on the document.
        </Typography>
        {customer && invoiceTo === TaxInvoiceRequestInvoiceTo.Customer && (
          <>
            <Typography marginBottom={0.5} variant="h6">
              Invoice To
            </Typography>
            <Typography id="invoiceToLine1" variant="body1">
              {customer?.name}
            </Typography>
            <Typography id="invoiceToLine2" variant="body1">
              {customer?.address?.full}
            </Typography>
            {customer?.abn && customer.abn.length && (
              <Typography id="invoiceToLine3" variant="body1">
                ABN: {customer?.abn}
              </Typography>
            )}
          </>
        )}
        {invoiceTo === TaxInvoiceRequestInvoiceTo.Lender && (
          <>
            <Typography marginBottom={0.5} variant="h6">
              Invoice To
            </Typography>
            <Typography id="invoiceToLine1" variant="body1">
              {lender?.businessName}
            </Typography>
            <Typography id="invoiceToLine2" variant="body1">
              {lender?.address?.full ?? ''}
            </Typography>
          </>
        )}
        {customer && (
          <>
            <Typography marginBottom={0.5} marginTop={2} variant="h6">
              Delivery To
            </Typography>
            <Typography id="deliveryToLine1" variant="body1">
              {customer?.name}
            </Typography>
            <Typography id="deliveryToLine2" variant="body1">
              {customer?.address?.full}
            </Typography>
            {customer?.abn && customer?.abn.length && (
              <Typography id="deliveryToLine3" variant="body1">
                ABN: {customer?.abn}
              </Typography>
            )}
          </>
        )}
        <Typography marginBottom={0.5} marginTop={2} variant="h6">
          Required Details
        </Typography>
        <List sx={{ marginLeft: 3, listStyle: 'disc' }}>
          <ListItem disablePadding sx={{ display: 'list-item' }}>
            <Typography variant="body1">
              Invoice to and delivery to information shown separately on the invoice with the same details as shown
              above.
            </Typography>
          </ListItem>
          <ListItem disablePadding sx={{ display: 'list-item' }}>
            <Typography variant="body1">Condition as new, used or demo</Typography>
          </ListItem>
          <ListItem disablePadding sx={{ display: 'list-item' }}>
            <Typography variant="body1">Asset make, model and year</Typography>
          </ListItem>
          <ListItem disablePadding sx={{ display: 'list-item' }}>
            <Typography variant="body1">Build date/month and compliance date/month</Typography>
          </ListItem>
          <ListItem disablePadding sx={{ display: 'list-item' }}>
            <Typography variant="body1">Asset identifiers e.g. VIN, serial number, engine number</Typography>
          </ListItem>
          <ListItem disablePadding sx={{ display: 'list-item' }}>
            <Typography variant="body1">Registration number and expiry</Typography>
          </ListItem>
          <ListItem disablePadding sx={{ display: 'list-item' }}>
            <Typography variant="body1">Colour</Typography>
          </ListItem>
          <ListItem disablePadding sx={{ display: 'list-item' }}>
            <Typography variant="body1">Odometer reading</Typography>
          </ListItem>
          <ListItem disablePadding sx={{ display: 'list-item' }}>
            <Typography variant="body1">Purchase price, deposit and GST shown separately</Typography>
          </ListItem>
          <ListItem disablePadding sx={{ display: 'list-item' }}>
            <Typography variant="body1">Trade-in details (if applicable)</Typography>
          </ListItem>
          <ListItem disablePadding sx={{ display: 'list-item' }}>
            <Typography variant="body1">
              Your dealer bank account details with account name, BSB number and account number.
            </Typography>
          </ListItem>
          <ListItem disablePadding sx={{ display: 'list-item' }}>
            <Typography variant="body1">Your dealer licence number</Typography>
          </ListItem>
        </List>
      </CardContent>
    </Card>
  );
};
