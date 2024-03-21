import { KeyValue, LayoutGrid, LayoutGridItem, MasterScaleRange } from '@/components';
import { DateFormat } from '@/constants';
import { Stack, Typography } from '@mui/material';
import { format } from 'date-fns';

// TODO: will update the types once the BE is merged to prod
export type EquifaxScoreType = {
  scoreCardId: string;
  riskOdd: number;
  score: number;
};

export type EquifaxScoreSeekerDetailsData = {
  reportType: string;
  accountType: string;
  ammountRequired: App.Data.MoneyData;
  scorecards: EquifaxScoreType[];
  fileNumber: string;
  user: string;
  date: string;
  reference: string;
};

export interface EquifaxScoreSeekerDetailsProps {
  data: EquifaxScoreSeekerDetailsData;
}

export const EquifaxScoreSeekerDetails = ({
  data: { reportType, accountType, ammountRequired, scorecards, fileNumber, user, date, reference },
}: EquifaxScoreSeekerDetailsProps) => {
  return (
    <Stack spacing={2}>
      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 2 }} mb={1}>
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <Typography variant="h4">Score Seeker Summary</Typography>
        </LayoutGridItem>
        <KeyValue keyText={'Report Type'} valueText={reportType} />
        <KeyValue keyText={'Account Type'} valueText={accountType} />
        <KeyValue keyText={'Amount Required'} valueText={ammountRequired.currency} />
      </LayoutGrid>

      <LayoutGrid breakPoints={{ xs: 12, sm: 6, md: 2 }}>
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <Typography variant="h4">Details</Typography>
        </LayoutGridItem>
      </LayoutGrid>
      {scorecards.map((card) => (
        <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 2 }}>
          <KeyValue keyText={card.scoreCardId} valueText={card.score} />
          <KeyValue keyText={'Risk Odds'} valueText={card.riskOdd} />
          <LayoutGridItem breakPoints={{ sm: 12, md: 2 }} p={0} />
          <LayoutGridItem breakPoints={{ sm: 12, md: 6 }}>
            <MasterScaleRange value={card.score} />
          </LayoutGridItem>
        </LayoutGrid>
      ))}

      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 2 }}>
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <Typography variant="h4">Additional Information</Typography>
        </LayoutGridItem>
        <KeyValue keyText={'File Number'} valueText={fileNumber} />
        <KeyValue keyText={'User'} valueText={user} />
        <KeyValue keyText={'Date'} valueText={format(date, DateFormat.DAY_MONTH_YEAR_TIME)} />
        <KeyValue keyText={'Reference'} valueText={reference} />
      </LayoutGrid>
    </Stack>
  );
};
