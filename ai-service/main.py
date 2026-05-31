from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from typing import Optional, List
import os
from dotenv import load_dotenv
from services.summarizer import LegalSummarizer
from services.precedent_finder import PrecedentFinder
from services.legal_analyzer import LegalAnalyzer

load_dotenv()

app = FastAPI(title="AI Court Service", version="1.0.0")

# Initialize services
summarizer = LegalSummarizer()
precedent_finder = PrecedentFinder()
legal_analyzer = LegalAnalyzer()

# Request models
class SummarizeRequest(BaseModel):
    text: str
    document_type: Optional[str] = "legal"

class PrecedentRequest(BaseModel):
    description: str
    jurisdiction: Optional[str] = "Nigeria"

class ResearchRequest(BaseModel):
    query: str

class ContractAnalysisRequest(BaseModel):
    text: str

class OutcomePredictionRequest(BaseModel):
    description: str
    precedents: Optional[List[str]] = []

@app.get("/")
async def root():
    return {"message": "AI Court Service is running", "status": "healthy"}

@app.post("/api/summarize")
async def summarize_document(request: SummarizeRequest):
    """Summarize legal documents"""
    try:
        result = summarizer.summarize(request.text, request.document_type)
        return result
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))

@app.post("/api/precedents")
async def find_precedents(request: PrecedentRequest):
    """Find relevant legal precedents"""
    try:
        result = precedent_finder.find_precedents(request.description, request.jurisdiction)
        return result
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))

@app.post("/api/research")
async def legal_research(request: ResearchRequest):
    """Legal research assistant"""
    try:
        result = legal_analyzer.research(request.query)
        return result
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))

@app.post("/api/analyze-contract")
async def analyze_contract(request: ContractAnalysisRequest):
    """Analyze legal contracts"""
    try:
        result = legal_analyzer.analyze_contract(request.text)
        return result
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))

@app.post("/api/predict-outcome")
async def predict_outcome(request: OutcomePredictionRequest):
    """Predict case outcome"""
    try:
        result = legal_analyzer.predict_outcome(request.description, request.precedents)
        return result
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))

if __name__ == "__main__":
    import uvicorn
    port = int(os.getenv("PORT", 8000))
    uvicorn.run(app, host="0.0.0.0", port=port)
