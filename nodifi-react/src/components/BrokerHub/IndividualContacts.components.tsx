import { Contact, LayoutGrid, LenderResourcesSearch } from '@/components';
import { IndividualContactsData, IndividualContactsProps } from '@/pages';
import { EmailOutlined, LocalPhoneOutlined } from '@mui/icons-material';
import { Box, Stack, Typography } from '@mui/material';
import { useEffect, useState } from 'react';

export const IndividualContacts = ({ keys, data }: IndividualContactsProps) => {
  const [searchTerm, setSearchTerm] = useState('');
  const [contactsData, setContactsData] = useState<IndividualContactsData>(data);
  const [filteredContacts, setFilteredContacts] = useState<IndividualContactsData>({});

  function handleChange(text: string): void {
    setSearchTerm(text);
  }

  useEffect(() => {
    setContactsData(data);
  }, [data]);

  useEffect(() => {
    const keyword = searchTerm.toLocaleLowerCase().trim();

    if (keyword.length === 0) {
      setFilteredContacts(contactsData);
    }

    const filtered: IndividualContactsData = {};

    keys.forEach((key) => {
      const temp = contactsData[key]?.filter((contact: Contact) => {
        return (
          contact.name.toLocaleLowerCase().includes(keyword) || contact.email.toLocaleLowerCase().includes(keyword)
        );
      });

      if (temp && temp.length > 0) {
        filtered[key] = temp;
      }
    });

    setFilteredContacts(filtered);
  }, [searchTerm, contactsData, keys]);

  return (
    <Stack spacing={4}>
      <LenderResourcesSearch
        onChange={handleChange}
        resultCount={3}
        sx={{
          pb: 2,
        }}
      />

      {keys.map((name) => {
        return (
          <Stack key={name} spacing={1}>
            <Typography variant="h5">{name}</Typography>

            <LayoutGrid spacing={{ xs: 2, sm: 2 }} breakPoints={{ xs: 12, md: 6 }}>
              {filteredContacts[name]?.map((item: Contact) => {
                return (
                  <Stack spacing={2}>
                    <Stack direction="row" spacing={2}>
                      <Box sx={{ flex: 1 }}>
                        <Typography fontWeight={700}>{item.name}</Typography>
                        <Typography>{item.position}</Typography>
                      </Box>

                      <Box sx={{ flex: 2 }}>
                        {item.phone && (
                          <Stack direction="row" spacing={1} alignItems="center">
                            <LocalPhoneOutlined fontSize="small" />
                            <Typography>{item.phone}</Typography>
                          </Stack>
                        )}
                        {item.email && (
                          <Stack direction="row" spacing={1} alignItems="center">
                            <EmailOutlined fontSize="small" />
                            <Typography fontSize={14} sx={{ wordBreak: 'break-word' }}>
                              {item.email}
                            </Typography>
                          </Stack>
                        )}
                      </Box>
                    </Stack>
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
