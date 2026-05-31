from langchain_openai import ChatOpenAI
from langchain.chains import LLMChain
from langchain.prompts import PromptTemplate
import os

class LegalSummarizer:
    def __init__(self):
        self.llm = ChatOpenAI(
            model="gpt-4",
            temperature=0.3,
            api_key=os.getenv("OPENAI_API_KEY")
        )
        
        self.summary_prompt = PromptTemplate(
            input_variables=["text", "document_type"],
            template="""
            You are an expert Nigerian legal assistant. Summarize the following {document_type} document.
            
            Provide:
            1. A concise summary (200-300 words)
            2. Key points (bullet points)
            3. Important dates mentioned
            4. Parties involved
            5. Legal issues addressed
            
            Document:
            {text}
            
            Format your response as JSON with keys: summary, key_points, dates, parties, legal_issues, confidence
            """
        )
        
        self.chain = LLMChain(llm=self.llm, prompt=self.summary_prompt)
    
    def summarize(self, text: str, document_type: str = "legal") -> dict:
        """Summarize a legal document"""
        try:
            # For long documents, truncate to fit token limits
            if len(text) > 10000:
                text = text[:10000] + "... [document truncated]"
            
            result = self.chain.run(text=text, document_type=document_type)
            
            # Parse the JSON response
            import json
            import re
            
            # Extract JSON from response
            json_match = re.search(r'\{.*\}', result, re.DOTALL)
            if json_match:
                parsed_result = json.loads(json_match.group())
                return {
                    "success": True,
                    "summary": parsed_result.get("summary", ""),
                    "key_points": parsed_result.get("key_points", []),
                    "dates": parsed_result.get("dates", []),
                    "parties": parsed_result.get("parties", []),
                    "legal_issues": parsed_result.get("legal_issues", []),
                    "confidence": parsed_result.get("confidence", 85),
                    "tokens_used": len(text) // 4
                }
            else:
                return {
                    "success": True,
                    "summary": result,
                    "confidence": 75,
                    "tokens_used": len(text) // 4
                }
        except Exception as e:
            raise Exception(f"Summarization failed: {str(e)}")
