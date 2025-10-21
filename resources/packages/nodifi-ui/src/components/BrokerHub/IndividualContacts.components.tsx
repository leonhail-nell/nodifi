import EmailOutlined from '@mui/icons-material/EmailOutlined';
import LocalPhoneOutlined from '@mui/icons-material/LocalPhoneOutlined';
import { Divider, Stack, Typography } from '@mui/material';
import { Contact } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { IndividualContactsData } from '../../types/brokerhub';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { SearchField } from '../Forms/SearchField.component';

interface IndividualContactsProps {
  contacts: IndividualContactsData;
}

export const IndividualContacts = ({ contacts }: IndividualContactsProps) => {
  const [filteredContacts, setFilteredContacts] = useState<IndividualContactsData>(contacts);

  const handleChange = useCallback(
    (text: string) => {
      const keyword = text.toLocaleLowerCase().trim();

      if (keyword.length === 0) {
        setFilteredContacts(contacts);
      }

      const filtered: IndividualContactsData = {};

      Object.keys(contacts).forEach((key) => {
        const searches = contacts[key]?.filter((contact: Contact) => {
          return (
            contact.name.toLocaleLowerCase().includes(keyword) || contact.email.toLocaleLowerCase().includes(keyword)
          );
        });

        if (searches && searches.length > 0) {
          filtered[key] = searches;
        }
      });

      setFilteredContacts(filtered);
    },
    [contacts, setFilteredContacts]
  );

  const resultCount = useMemo(() => {
    return Object.keys(filteredContacts).reduce((acc, name) => {
      return acc + (filteredContacts[name]?.length ?? 0);
    }, 0);
  }, [filteredContacts]);

  return (
    <Stack spacing={2}>
      <SearchField
        onSearch={handleChange}
        size="large"
        endInputAdornment={
          <Typography variant="small" sx={(theme) => ({ color: theme.palette.text.secondary })} noWrap>
            {resultCount} {resultCount === 1 ? ' Result' : ' Results'}
          </Typography>
        }
      />
      {Object.keys(filteredContacts).map((name) => {
        return (
          <Stack key={name} spacing={2} className="state">
            <Typography variant="h4">{name}</Typography>

            <LayoutGrid spacing={{ xs: 2, sm: 4 }} breakPoints={{ xs: 12, md: 6 }}>
              {filteredContacts[name]?.map((item: Contact) => {
                return (
                  <Stack key={item.email} spacing={2}>
                    <Stack direction="row" spacing={2}>
                      <Stack sx={{ flex: 1 }} spacing={1}>
                        <Typography variant="body2">{item.name}</Typography>
                        <Typography>{item.position}</Typography>
                      </Stack>

                      <Stack sx={{ flex: 2 }} spacing={1}>
                        {item.phone && (
                          <Stack direction="row" spacing={2} alignItems="center">
                            <LocalPhoneOutlined fontSize="small" />
                            <Typography>{item.phone}</Typography>
                          </Stack>
                        )}
                        {item.email && (
                          <Stack direction="row" spacing={2} alignItems="center">
                            <EmailOutlined fontSize="small" />
                            <Typography sx={{ wordBreak: 'break-word' }}>{item.email}</Typography>
                          </Stack>
                        )}
                      </Stack>
                    </Stack>
                    <Divider />
                  </Stack>
                );
              })}
            </LayoutGrid>
          </Stack>
        );
      })}
    </Stack>
  );
};
