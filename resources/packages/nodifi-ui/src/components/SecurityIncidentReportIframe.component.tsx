type SecurityIncidentReportIframeProps = {
  width?: string;
  height?: string;
};

export const SecurityIncidentReportIframe = ({
  width = '590px',
  height = '1500px',
}: SecurityIncidentReportIframeProps) => {
  return (
    <iframe
      src="https://forms.clickup.com/36826178/f/133v22-90922/8KO5CAYLZCG6F4GDL4"
      style={{
        width,
        height,
        border: 'none',
        display: 'block',
      }}
    ></iframe>
  );
};
