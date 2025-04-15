import { Stack, Typography } from '@mui/material';
import { format } from 'date-fns';
import { DateFormat } from '../../constants';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { MasterScaleRange } from '../common/MasterScaleRange.component';

export interface EquifaxScoreSeekerDetailsProps {
  data: App.Equifax.Data.ScoreSeeker.Responses.ScoreSeekerData & {
    accountType?: App.Equifax.Data.ConsumerAccountType;
  };
}

export const EquifaxScoreSeekerDetails = ({
  data: { reportType, accountType, enquiryAmount, scorecard, fileNumber, user, dateCreated, currentAddress, fullName },
}: EquifaxScoreSeekerDetailsProps) => {
  return (
    <Stack spacing={2}>
      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 2 }} mb={1}>
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <Typography variant="h4">Score Seeker Summary</Typography>
        </LayoutGridItem>
        <KeyValue keyText={'Report Type'} valueText={reportType} />
        <KeyValue keyText={'Account Type'} valueText={accountType.code} />
        <KeyValue keyText={'Amount Required'} valueText={enquiryAmount?.currency} />
      </LayoutGrid>

      <LayoutGrid breakPoints={{ xs: 12, sm: 6, md: 2 }}>
        <LayoutGridItem breakPoints={{ xs: 12 }} mb={1}>
          <Typography variant="h4">Request Details</Typography>
        </LayoutGridItem>
        <KeyValue keyText={'Name'} valueText={fullName} />
        <KeyValue keyText={'Address'} valueText={currentAddress} />
      </LayoutGrid>

      <LayoutGrid breakPoints={{ xs: 12, sm: 6, md: 2 }}>
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <Typography variant="h4">Results</Typography>
        </LayoutGridItem>
      </LayoutGrid>
      {scorecard.scores.map((card) => (
        <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 2 }} key={card.score}>
          <KeyValue keyText={card.scoreCardId} valueText={card.score} />
          <KeyValue keyText={'Risk Odds'} valueText={card.riskOdd} />
          <LayoutGridItem breakPoints={{ sm: 12, md: 2 }} p={0} />
          <LayoutGridItem breakPoints={{ sm: 12, md: 6 }}>
            <MasterScaleRange value={parseInt(card.score)} />
          </LayoutGridItem>
        </LayoutGrid>
      ))}

      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 2 }}>
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <Typography variant="h4">Additional Information</Typography>
        </LayoutGridItem>
        <KeyValue keyText={'File Number'} valueText={fileNumber} />
        <KeyValue keyText={'User'} valueText={user} />
        <KeyValue keyText={'Date'} valueText={format(dateCreated, DateFormat.DAY_MONTH_YEAR_TIME)} />
        <KeyValue keyText={'Reference'} valueText={scorecard.equifaxId} />
      </LayoutGrid>
    </Stack>
  );
};
