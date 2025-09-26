import { Chip, CircularProgress, ListItem, ListItemIcon, Radio, Stack, Typography } from '@mui/material';
import { memo, ReactElement } from 'react';
import { ParsedAbrResult } from '../../utils/parseAbrResults';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { ParseNameSearchResultsInterface } from './AbnLookup.component';

interface AbnLookupDrawerMobileListProps {
  abnResults: ParseNameSearchResultsInterface[];
  isLoading?: boolean;
  selected?: string;
  handleAbnSelect: (id: string, value: string) => void;
  filterComponent: ReactElement;
}

const AbnLookupMobileRow = memo(
  ({
    abnData,
    onSelect,
    selected,
  }: {
    abnData: ParsedAbrResult;
    onSelect: (id: string, value: string) => void;
    selected?: string;
  }) => (
    <ListItem disablePadding divider sx={{ pl: 0.5, pr: 2, py: 1.5 }} onClick={() => onSelect(abnData.id, abnData.abn)}>
      <ListItemIcon sx={{ minWidth: 40, alignSelf: 'center' }}>
        <Radio checked={selected === abnData.id} />
      </ListItemIcon>
      <Stack spacing={1} flex={1}>
        <Typography variant={'body2'}>{abnData.name}</Typography>
        <Stack direction={'row'} alignItems={'center'} spacing={1}>
          {abnData.status && (
            <Chip
              label={abnData.status}
              size={'small'}
              variant={'light'}
              color={abnData.status === 'Active' ? 'success' : 'error'}
            />
          )}
          <Typography>{abnData.abn}</Typography>
        </Stack>
        <LayoutGrid breakPoints={{ xs: 6 }}>
          <KeyValue keyText={'Type'} valueText={abnData.type} />
          <KeyValue keyText={'Location'} valueText={`${abnData.postcode} ${abnData.state}`} />
        </LayoutGrid>
      </Stack>
    </ListItem>
  )
);

export const AbnLookupDrawerMobileList = ({
  abnResults,
  isLoading,
  selected,
  handleAbnSelect,
  filterComponent,
}: AbnLookupDrawerMobileListProps): ReactElement => {
  return (
    <Stack>
      {isLoading ? (
        <Stack flexDirection={'row'} justifyContent={'center'} padding={4}>
          <CircularProgress />
        </Stack>
      ) : (abnResults?.length ?? 0 > 0) ? (
        <Stack>
          {filterComponent}
          {abnResults?.map((element) => (
            <AbnLookupMobileRow key={element.id} abnData={element} onSelect={handleAbnSelect} selected={selected} />
          ))}
        </Stack>
      ) : (
        <Typography variant={'body2'} padding={2} color={'text.secondary'}>
          No results found
        </Typography>
      )}
    </Stack>
  );
};
