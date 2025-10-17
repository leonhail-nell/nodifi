import { Stack } from '@mui/material';
import { formatNumber } from '@nodifi/utils';
import { useMemo } from 'react';
import { useParams } from 'react-router-dom';
import { KeyValue, LayoutGrid } from '../../../components';
import { useGetCurrentDirectIntegration } from '../../../hooks';

export const SubmissionSummary = () => {
  const { application } = useParams();
  const { data } = useGetCurrentDirectIntegration(application);

  const balloonText = useMemo(
    () => `${data?.submissionSummary.balloon?.amount.currency} (${data?.submissionSummary.balloon?.percentage}%)`,
    [data?.submissionSummary.balloon]
  );

  return (
    <Stack spacing={2}>
      <LayoutGrid spacing={2} breakPoints={{ sm: 6, md: 4, lg: 3, xl: 2 }}>
        <KeyValue keyText={'Loan Writer Email'} valueText={data?.submissionSummary.loanWriterEmail} />
        {data?.submissionSummary.applicationNumber && (
          <KeyValue keyText={'Application Number'} valueText={data.submissionSummary.applicationNumber} />
        )}
        <KeyValue keyText={'Required Amount'} valueText={data?.submissionSummary.requiredAmount?.currency} />
        <KeyValue
          keyText={'Customer Rate'}
          valueText={
            data?.submissionSummary.customerRate
              ? formatNumber({
                  value: data.submissionSummary.customerRate / 100,
                  options: { style: 'percent', minimumFractionDigits: 2 },
                })
              : null
          }
        />
        <KeyValue
          keyText={'Base Rate'}
          valueText={
            data?.submissionSummary.baseRate
              ? formatNumber({
                  value: data.submissionSummary.baseRate / 100,
                  options: { style: 'percent', minimumFractionDigits: 2 },
                })
              : null
          }
        />
        <KeyValue keyText={'Term'} valueText={data?.submissionSummary.term} />
        <KeyValue keyText={'Balloon'} valueText={balloonText} />
        <KeyValue keyText={'Origination Fee'} valueText={data?.submissionSummary.originationFee?.currency} />
        <KeyValue keyText={'Establishment Fee'} valueText={data?.submissionSummary.establishmentFee?.currency} />
        <KeyValue keyText={'Brokerage (Inc GST)'} valueText={data?.submissionSummary.brokerageIncGst?.currency} />
      </LayoutGrid>
    </Stack>
  );
};
