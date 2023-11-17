import { Contact } from '@/components';
import { LenderResourcesSearch } from '@/pages/BrokerHub/components';
import { IndividualContactsData, IndividualContactsProps } from '@/pages/BrokerHub/types';
import { EmailOutlined, LocalPhoneOutlined } from '@mui/icons-material';
import { Box, Stack, Typography } from '@mui/material';
import Grid from '@mui/system/Unstable_Grid';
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
    <Stack direction="column" spacing={4} sx={{ pb: 4 }}>
      <LenderResourcesSearch
        onChange={handleChange}
        resultCount={3}
        sx={{
          pb: 2,
        }}
      />
      {keys.map((name) => {
        return (
          <Box key={name}>
            <Typography variant="h5" sx={{ fontWeight: 700 }}>
              {name}
            </Typography>
            <Box>
              <Grid container rowSpacing={{ xs: 2, sm: 4 }} columnSpacing={{ xs: 2, sm: 4 }} width={'100%'}>
                {filteredContacts[name]?.map((item: Contact) => {
                  return (
                    <Grid sm={12} md={6} key={item.name}>
                      <Stack sx={{ borderBottom: 1, borderColor: 'divider', pb: 4 }} spacing={1}>
                        <Grid container>
                          <Grid sm={5}>
                            <Typography fontWeight={700}>{item.name}</Typography>
                            <Typography>{item.position}</Typography>
                          </Grid>
                          <Grid sm={7}>
                            {item.phone && (
                              <Stack direction="row" spacing={1}>
                                <LocalPhoneOutlined />
                                <Typography>{item.phone}</Typography>
                              </Stack>
                            )}
                            {item.email && (
                              <Stack direction="row" spacing={1}>
                                <EmailOutlined />
                                <Typography fontSize={14} sx={{ wordBreak: 'break-word' }}>
                                  {item.email}
                                </Typography>
                              </Stack>
                            )}
                          </Grid>
                        </Grid>
                      </Stack>
                    </Grid>
                  );
                })}
              </Grid>
            </Box>
          </Box>
        );
      })}
    </Stack>
  );
};
