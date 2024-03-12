import { Box, Typography } from '@mui/material';
import { ReactElement } from 'react';

export const AbnLookupDescription = (): ReactElement => {
  return (
    <Box>
      <Box sx={{ mt: 3 }}>
        <Typography variant="h5" sx={{ fontWeight: 400 }}>
          The ABN lookup tool searches the
          <b> Australian Business Register </b>
          database to find ABN’s and their current and historical company details.
        </Typography>
      </Box>
      <Box sx={{ mt: 3 }}>
        <Typography variant="h5" sx={{ fontWeight: 400 }}>
          This tool is also available when completing the roles for a commercial application allowing you to quickly
          pre-fill the details from the database directly into the application.
        </Typography>
      </Box>
      <Box sx={{ mt: 3 }}>
        <Typography variant="body1" sx={(theme) => ({ color: theme.palette.grey['500'] })}>
          Please note. If you are wanting to generate a company extract please use the SimpleKYC tool to check the ASIC
          database.
        </Typography>
      </Box>
    </Box>
  );
};
