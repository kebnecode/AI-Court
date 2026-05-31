from langchain_openai import ChatOpenAI
from langchain.chains import LLMChain
from langchain.prompts import PromptTemplate
import os
import json

class PrecedentFinder:
    def __init__(self):
        self.llm = ChatOpenAI(
            model="gpt-4",
            temperature=0.3,
            api_key=os.getenv("OPENAI_API_KEY")
        )
        
        self.precedent_prompt = PromptTemplate(
            input_variables=["description", "jurisdiction"],
            template="""
            You are an expert Nigerian legal research assistant. Based on the following case description, 
            recommend relevant legal precedents from {jurisdiction} jurisdiction.
            
            Case Description: {description}
            
            Provide 5-7 relevant precedents with:
            1. Case name and citation
            2. Year decided
            3. Key legal principle established
            4. Relevance to the current case (explain why)
            5. Relevance score (0-100)
            
            Format your response as JSON with key "precedents" containing an array of precedent objects.
            """
        )
        
        self.chain = LLMChain(llm=self.llm, prompt=self.precedent_prompt)
    
    def find_precedents(self, description: str, jurisdiction: str = "Nigeria") -> dict:
        """Find relevant legal precedents"""
        try:
            result = self.chain.run(description=description, jurisdiction=jurisdiction)
            
            # Parse JSON response
            import re
            json_match = re.search(r'\{.*\}', result, re.DOTALL)
            if json_match:
                parsed_result = json.loads(json_match.group())
                return {
                    "success": True,
                    "precedents": parsed_result.get("precedents", []),
                    "total_found": len(parsed_result.get("precedents", []))
                }
            else:
                return {
                    "success": True,
                    "precedents": [],
                    "raw_response": result,
                    "total_found": 0
                }
        except Exception as e:
            raise Exception(f"Precedent search failed: {str(e)}")
