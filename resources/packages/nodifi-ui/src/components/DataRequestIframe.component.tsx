type DataRequestIframeProps = {
  width?: string;
  height?: string;
};

export const DataRequestIframe = ({ width = '590px', height = '1500px' }: DataRequestIframeProps) => {
  return (
    <iframe
      src="https://forms.clickup.com/36826178/f/133v22-217696/ZHAP3NUG89AGEAQ8B5"
      style={{
        width,
        height,
        border: 'none',
        display: 'block',
      }}
    ></iframe>
  );
};
