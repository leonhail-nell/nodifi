import { Box, Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { TypeOfNodifiEnumKindsLiability } from '@nodifi/types';
import currency from 'currency.js';
import { NodifiInsightsItem } from '../types';

export const AccountInsightsContent = ({ insight }: { insight: NodifiInsightsItem }) => {
  const financialInstitution = insight.items.find((item) => item.label === 'financialInstitution')?.value;
  const otherFinancialInstitution = insight.items.find((item) => item.label === 'otherFinancialInstitution')?.value;

  return (
    <Stack direction={'row'} spacing={1} alignItems="center">
      <Typography variant="body2">
        {`${t(insight.items.at(0)?.value as TypeOfNodifiEnumKindsLiability, { ns: 'kinds' })} with ${financialInstitution === 'Other' ? otherFinancialInstitution : financialInstitution}`}
      </Typography>
      <Stack direction="row" spacing={0.5} alignItems={'center'}>
        <Box px={1.5}>
          <Typography>
            {currency(insight.items.find((item) => item.label === 'amount')?.value || '').format()}
          </Typography>
        </Box>
      </Stack>
    </Stack>
  );
};
