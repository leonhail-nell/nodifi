import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import PersonOutlineOutlined from '@mui/icons-material/PersonOutlineOutlined';
import SearchIcon from '@mui/icons-material/Search';
import {
  CircularProgress,
  Divider,
  InputAdornment,
  Stack,
  TextField,
  ToggleButton,
  ToggleButtonGroup,
  Typography,
} from '@mui/material';
import { CrmEnumsEntityType, TypeOfCrmEnumsEntityType } from '@nodifi/types';
import { ChangeEvent, useCallback } from 'react';
import { useOnInView } from 'react-intersection-observer';
import { ConnectionListItem } from './ConnectionListItem.component';

interface ConnectionListProps {
  searchTerm: string;
  entityType?: TypeOfCrmEnumsEntityType | null;
  connections: App.Crm.Organisations.Data.Responses.ApplicableRelationshipData[];
  isLoading: boolean;
  fetchNextPage?: () => void;
  hasNextPage?: boolean;
  isFetchingNextPage?: boolean;
  onChangeSearch: (event: ChangeEvent<HTMLInputElement>) => void;
  onChangeEntityType: (type: TypeOfCrmEnumsEntityType | null) => void;
  onSelect: (connection: App.Crm.Organisations.Data.Responses.ApplicableRelationshipData) => void;
}

export const ConnectionList = ({
  searchTerm,
  entityType,
  connections,
  isLoading,
  fetchNextPage,
  hasNextPage,
  isFetchingNextPage,
  onChangeSearch,
  onChangeEntityType,
  onSelect,
}: ConnectionListProps) => {
  const fetchNextPageCallback = useCallback(() => {
    if (hasNextPage && !isFetchingNextPage && fetchNextPage) {
      fetchNextPage();
    }
  }, [fetchNextPage, hasNextPage, isFetchingNextPage]);

  const inViewRef = useOnInView((inView) => inView && fetchNextPageCallback());

  return (
    <Stack height={'100%'}>
      <Stack direction={'row'} spacing={3} sx={{ px: 3, pb: 2 }}>
        <TextField
          placeholder={'Search'}
          variant={'outlined'}
          fullWidth
          value={searchTerm}
          onChange={onChangeSearch}
          slotProps={{
            input: {
              startAdornment: (
                <InputAdornment position={'start'}>
                  <SearchIcon />
                </InputAdornment>
              ),
            },
          }}
        />
        <ToggleButtonGroup
          exclusive
          size={'medium'}
          value={entityType}
          onChange={(_, value) => onChangeEntityType(value)}
        >
          <ToggleButton value={CrmEnumsEntityType.Organisation}>
            <BusinessOutlined />
          </ToggleButton>
          <ToggleButton value={CrmEnumsEntityType.Individual}>
            <PersonOutlineOutlined />
          </ToggleButton>
        </ToggleButtonGroup>
      </Stack>
      <Stack flexGrow={1} overflow={'auto'}>
        {isLoading && (
          <Stack sx={{ px: 3, py: 4 }} alignItems={'center'} justifyContent={'center'}>
            <CircularProgress />
          </Stack>
        )}
        {!isLoading &&
          connections.map((connection) => {
            return (
              <ConnectionListItem
                key={`${connection.entityType}-${connection.id}`}
                connection={connection}
                onClick={() => onSelect(connection)}
              />
            );
          })}

        {!isLoading && connections.length === 0 && (
          <Stack sx={{ px: 3, py: 4 }} alignItems={'center'}>
            <Typography color={'text.secondary'}>No results returned.</Typography>
          </Stack>
        )}

        {isFetchingNextPage && (
          <Stack sx={{ px: 3, py: 2 }} alignItems={'center'}>
            <CircularProgress size={24} />
          </Stack>
        )}
        {hasNextPage && <Divider ref={inViewRef} />}
      </Stack>
    </Stack>
  );
};
