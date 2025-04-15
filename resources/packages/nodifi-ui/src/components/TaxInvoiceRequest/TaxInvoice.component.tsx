import { Stack } from '@mui/material';
import { useEffect, useMemo, useState } from 'react';
import { useCurrentUser, useCustomer, useLenders } from '../../hooks';
import { TaxInvoiceRequestInvoiceTo, TypeOfTaxInvoiceRequestInvoiceTo } from '../../types';
import { TaxInvoiceRequestCopy } from './TaxInvoiceRequestCopy.component';
import { TaxInvoiceRequestForm } from './TaxInvoiceRequestForm.component';

export const TaxInvoice = ({ application }: { application?: string }) => {
  const { data: customer } = useCustomer(application);
  const { data } = useCurrentUser();
  const { data: lenders } = useLenders();
  const [replyTo, setReplyTo] = useState<App.Data.UserListData | null>(null);
  const [invoiceTo, setInvoiceTo] = useState<TypeOfTaxInvoiceRequestInvoiceTo>(TaxInvoiceRequestInvoiceTo.Customer);
  const [lender, setLender] = useState<App.Data.LenderData>();

  const selectedLender = useMemo(() => (!lender && lenders?.length ? lenders.at(0) : lender), [lenders, lender]);

  useEffect(() => {
    if (data?.user) {
      setReplyTo(data?.user);
    }
  }, [data?.user]);

  return (
    <Stack spacing={2}>
      <TaxInvoiceRequestForm
        setReplyTo={setReplyTo}
        replyTo={replyTo}
        setInvoiceTo={setInvoiceTo}
        invoiceTo={invoiceTo}
        setLender={setLender}
        lender={selectedLender}
        lenders={lenders}
        customer={customer}
      />
      <TaxInvoiceRequestCopy invoiceTo={invoiceTo} replyTo={replyTo} customer={customer} lender={selectedLender} />
    </Stack>
  );
};
