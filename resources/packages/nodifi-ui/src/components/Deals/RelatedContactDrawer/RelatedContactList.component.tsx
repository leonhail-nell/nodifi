import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import PersonOutlineOutlined from '@mui/icons-material/PersonOutlineOutlined';
import SearchIcon from '@mui/icons-material/Search';
import {
  CircularProgress,
  InputAdornment,
  Stack,
  TextField,
  ToggleButton,
  ToggleButtonGroup,
  Typography,
} from '@mui/material';
import { CrmDealsEnumRelatedContactType, TypeOfCrmDealsEnumRelatedContactType } from '@nodifi/types';
import { ChangeEvent } from 'react';
import { RelatedContactListItem } from './RelatedContactListItem.component';

interface ContactListProps {
  searchTerm: string;
  contactType: TypeOfCrmDealsEnumRelatedContactType;
  contacts: (App.Crm.Deals.Data.Responses.IndividualData | App.Crm.Deals.Data.Responses.OrganisationData)[];
  isLoading: boolean;
  onChangeSearch: (event: ChangeEvent<HTMLInputElement>) => void;
  onChangeContactType: (type: TypeOfCrmDealsEnumRelatedContactType) => void;
  onSelect: (
    contact: App.Crm.Deals.Data.Responses.IndividualData | App.Crm.Deals.Data.Responses.OrganisationData
  ) => void;
}

export const RelatedContactList = ({
  searchTerm,
  contactType,
  contacts,
  isLoading,
  onChangeSearch,
  onChangeContactType,
  onSelect,
}: ContactListProps) => {
  return (
    <Stack height={'100%'}>
      <Stack direction="row" spacing={3} sx={{ px: 3, pb: 2 }}>
        <TextField
          placeholder="Search"
          variant="outlined"
          fullWidth
          value={searchTerm}
          onChange={onChangeSearch}
          InputProps={{
            startAdornment: (
              <InputAdornment position="start">
                <SearchIcon />
              </InputAdornment>
            ),
          }}
        />
        <ToggleButtonGroup exclusive size={'medium'} value={contactType}>
          <ToggleButton
            value={CrmDealsEnumRelatedContactType.Organisation}
            onChange={() => onChangeContactType(CrmDealsEnumRelatedContactType.Organisation)}
          >
            <BusinessOutlined />
          </ToggleButton>
          <ToggleButton
            value={CrmDealsEnumRelatedContactType.Individual}
            onChange={() => onChangeContactType(CrmDealsEnumRelatedContactType.Individual)}
          >
            <PersonOutlineOutlined />
          </ToggleButton>
        </ToggleButtonGroup>
      </Stack>
      <Stack flexGrow={1} overflow={'auto'}>
        {isLoading && (
          <Stack sx={{ px: 3, py: 4 }} alignItems="center" justifyContent="center">
            <CircularProgress />
          </Stack>
        )}
        {!isLoading &&
          contacts.map((contact) => {
            return (
              <RelatedContactListItem
                key={contact.id}
                contact={contact}
                isBusiness={'abn' in contact}
                onClick={() => onSelect(contact)}
              />
            );
          })}

        {!isLoading && contacts.length === 0 && (
          <Stack sx={{ px: 3, py: 4 }} alignItems="center">
            <Typography color="text.secondary">No contacts found</Typography>
          </Stack>
        )}
      </Stack>
    </Stack>
  );
};
