import { Box, Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { TypeOfNodifiEnumKindsLiability } from '@nodifi/types';
import currency from 'currency.js';
import { useMemo } from 'react';
import { NodifiInsightsItem } from '../types';

export const AccountInsightsContent = ({ insight }: { insight: NodifiInsightsItem }) => {
  const financialInstitution = insight.items.find((item) => item.label === 'financialInstitution')?.value ?? '';
  const otherFinancialInstitution =
    insight.items.find((item) => item.label === 'otherFinancialInstitution')?.value ?? '';

  const label = useMemo(() => {
    if (!financialInstitution) {
      return t(insight.items.at(0)?.value as TypeOfNodifiEnumKindsLiability, { ns: 'kinds' });
    }

    return `${t(insight.items.at(0)?.value as TypeOfNodifiEnumKindsLiability, { ns: 'kinds' })} with ${financialInstitution === 'Other' ? otherFinancialInstitution : financialInstitution}`;
  }, [financialInstitution, insight, otherFinancialInstitution]);

  return (
    <Stack direction={'row'} spacing={1} alignItems="center" justifyContent="space-between">
      <Typography variant="body2">{label}</Typography>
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
